<?php

namespace App\Http\Middleware;

use App\Support\ActivityLogger;
use App\Support\SiteData;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceAdminIdleTimeout
{
    public const string SESSION_KEY = 'admin_last_activity_at';

    public function handle(Request $request, Closure $next): Response
    {
        $timeoutMinutes = SiteData::adminIdleTimeoutMinutes();

        if ($timeoutMinutes <= 0 || ! Auth::check() || ! $request->hasSession()) {
            return $next($request);
        }

        $now = now()->timestamp;
        $lastActivity = $request->session()->get(self::SESSION_KEY);

        if (is_numeric($lastActivity) && ($now - (int) $lastActivity) >= ($timeoutMinutes * 60)) {
            $actor = $request->user();
            if ($actor !== null) {
                ActivityLogger::record(
                    $request,
                    'logout',
                    'Autentikasi',
                    "Sesi ditutup otomatis oleh server karena tidak aktif selama {$timeoutMinutes} menit.",
                    $actor,
                );
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = "Sesi admin Anda ditutup otomatis karena tidak ada aktivitas selama {$timeoutMinutes} menit. Silakan masuk kembali.";

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 401);
            }

            return redirect()->route('login')->with('status', $message);
        }

        $request->session()->put(self::SESSION_KEY, $now);

        return $next($request);
    }
}
