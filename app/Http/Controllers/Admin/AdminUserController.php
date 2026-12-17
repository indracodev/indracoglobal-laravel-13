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
            ->orderBy('name')
            ->get();

        $adminCount = $users->where('is_admin', true)->count();

        return view('admin.users.index', [
            'users' => $users,
            'adminCount' => $adminCount,
        ]);
    }

    public function create(): View
    {
        $user = new User;
        $user->is_admin = true;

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
            'is_admin' => ['nullable', 'boolean'],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal harus :min karakter.',
        ]);

        $user = new User([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->is_admin = $request->boolean('is_admin');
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
            'is_admin' => ['nullable', 'boolean'],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal harus :min karakter.',
        ]);

        $isSelf = $request->user()?->id === $user->id;
        $wantsAdmin = $request->boolean('is_admin');

        if ($isSelf && ! $wantsAdmin) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mencabut hak akses admin dari akun Anda sendiri.');
        }

        $error = DB::transaction(static function () use ($user, $validated, $wantsAdmin): ?string {
            /** @var User $lockedUser */
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($lockedUser->is_admin && ! $wantsAdmin) {
                $adminCount = User::query()->where('is_admin', true)->lockForUpdate()->count();
                if ($adminCount <= 1) {
                    return 'Tidak dapat mencabut hak akses admin terakhir.';
                }
            }

            $lockedUser->name = trim($validated['name']);
            $lockedUser->email = $validated['email'];
            $lockedUser->is_admin = $wantsAdmin;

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
