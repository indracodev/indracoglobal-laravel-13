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
            ->orderByDesc('is_admin')
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'vcard_admin' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->get();

        $adminCount = $users->filter(static fn (User $account): bool => $account->isFullAdmin())->count();

        return view('admin.users.index', [
            'users' => $users,
            'adminCount' => $adminCount,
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

        $role = $request->has('role')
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
        $nextRole = $request->has('role')
            ? (string) $validated['role']
            : ($request->boolean('is_admin') ? User::ROLE_ADMIN : User::ROLE_NONE);
        $wantsFullAdmin = $nextRole === User::ROLE_ADMIN;

        if ($isSelf && ! $wantsFullAdmin) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mencabut hak akses Administrator dari akun Anda sendiri.');
        }

        $error = DB::transaction(static function () use ($user, $validated, $nextRole, $wantsFullAdmin): ?string {
            /** @var User $lockedUser */
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($lockedUser->isFullAdmin() && ! $wantsFullAdmin) {
                $adminCount = User::query()->where('is_admin', true)->lockForUpdate()->count();
                if ($adminCount <= 1) {
                    return 'Tidak dapat mencabut hak akses Administrator terakhir.';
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

            if ($lockedUser->is_admin) {
                $adminCount = User::query()->where('is_admin', true)->lockForUpdate()->count();
                if ($adminCount <= 1) {
                    return 'Tidak dapat menghapus akun admin terakhir.';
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
