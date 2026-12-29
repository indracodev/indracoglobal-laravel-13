<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnforceAdminIdleTimeout;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => __('ui.auth.throttle', ['seconds' => $seconds])])
                ->onlyInput('email');
        }

        $credentials = $request->safe()->only(['email', 'password']);
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['email' => __('ui.auth.failed')])
                ->onlyInput('email');
        }

        $user = $request->user();

        if ($user === null || ! $user->canAccessAdminPanel()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['email' => __('ui.auth.failed')])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put(EnforceAdminIdleTimeout::SESSION_KEY, now()->timestamp);

        if ($user->isVcardAdmin()) {
            $intended = (string) $request->session()->pull('url.intended', '');
            $intendedHost = (string) parse_url($intended, PHP_URL_HOST);
            $intendedPath = (string) parse_url($intended, PHP_URL_PATH);
            $baseUrl = rtrim($request->getBaseUrl(), '/');

            if ($baseUrl !== '' && str_starts_with($intendedPath, $baseUrl.'/')) {
                $intendedPath = substr($intendedPath, strlen($baseUrl));
            }

            $sameHost = $intendedHost === '' || strcasecmp($intendedHost, $request->getHost()) === 0;
            $allowedPath = $intendedPath === '/admin/vcards'
                || str_starts_with($intendedPath, '/admin/vcards/')
                || $intendedPath === '/admin/profile';

            if ($intended !== '' && $sameHost && $allowedPath) {
                return redirect()->to($intended);
            }

            return redirect()->route('admin.vcards.index');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse|JsonResponse
    {
        $isIdle = $request->input('reason') === 'idle';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isIdle) {
            $request->session()->flash(
                'status',
                'Sesi admin Anda ditutup otomatis karena tidak ada aktivitas. Silakan masuk kembali.',
            );
        }

        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('login')]);
        }

        return redirect()->route('login');
    }

    private function throttleKey(LoginRequest $request): string
    {
        return 'login:'.Str::transliterate(Str::lower($request->string('email')->toString())).'|'.$request->ip();
    }
}
