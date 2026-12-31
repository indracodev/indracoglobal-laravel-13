<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->orderByRaw("CASE role WHEN 'superadmin' THEN 1 WHEN 'admin' THEN 2 WHEN 'vcard_admin' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->get();

        $superAdminCount = $users->filter(static fn (User $account): bool => $account->isSuperAdmin())->count();

        return view('admin.users.index', [
            'users' => $users,
            'superAdminCount' => $superAdminCount,
        ]);
    }

    public function create(): View
    {
        $user = new User;
        $user->assignRole(User::ROLE_ADMIN);

        return view('admin.users.form', [
            'user' => $user,
            'isSelf' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim($request->string('email')->toString())),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
            'role' => ['nullable', 'string', Rule::in(User::ROLES)],
            'is_admin' => ['nullable', 'boolean'],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal harus :min karakter.',
        ]);

        $role = $request->filled('role')
            ? (string) $validated['role']
            : ($request->boolean('is_admin') ? User::ROLE_ADMIN : User::ROLE_NONE);

        $user = new User([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->assignRole($role);
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Request $request, User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'isSelf' => $request->user()?->id === $user->id,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim($request->string('email')->toString())),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', Password::min(8), 'confirmed'],
            'role' => ['nullable', 'string', Rule::in(User::ROLES)],
            'is_admin' => ['nullable', 'boolean'],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal harus :min karakter.',
        ]);

        $isSelf = $request->user()?->id === $user->id;
        $nextRole = $request->filled('role')
            ? (string) $validated['role']
            : ($request->boolean('is_admin') ? User::ROLE_ADMIN : User::ROLE_NONE);
        $wantsSuperAdmin = $nextRole === User::ROLE_SUPERADMIN;

        if ($isSelf && ! $wantsSuperAdmin) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mencabut hak akses Superadmin dari akun Anda sendiri.');
        }

        $error = DB::transaction(static function () use ($user, $validated, $nextRole, $wantsSuperAdmin): ?string {
            /** @var User $lockedUser */
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($lockedUser->isSuperAdmin() && ! $wantsSuperAdmin) {
                $superAdminCount = User::query()->superAdmins()->lockForUpdate()->count();
                if ($superAdminCount <= 1) {
                    return 'Tidak dapat mencabut hak akses Superadmin terakhir.';
                }
            }

            $lockedUser->name = trim($validated['name']);
            $lockedUser->email = $validated['email'];
            $lockedUser->assignRole($nextRole);

            if (! empty($validated['password'])) {
                $lockedUser->password = $validated['password'];
            }

            $lockedUser->save();

            return null;
        });

        if ($error !== null) {
            return back()->withInput()->with('error', $error);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan untuk masuk.');
        }

        $error = DB::transaction(static function () use ($user): ?string {
            /** @var User|null $lockedUser */
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->first();
            if ($lockedUser === null) {
                return null;
            }

            if ($lockedUser->isSuperAdmin()) {
                $superAdminCount = User::query()->superAdmins()->lockForUpdate()->count();
                if ($superAdminCount <= 1) {
                    return 'Tidak dapat menghapus akun Superadmin terakhir.';
                }
            }

            $lockedUser->delete();

            return null;
        });

        if ($error !== null) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', $error);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
