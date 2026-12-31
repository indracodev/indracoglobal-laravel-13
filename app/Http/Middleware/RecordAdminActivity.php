<?php

namespace App\Http\Middleware;

use App\Support\ActivityLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordAdminActivity
{
    /**
     * Record mutating admin requests automatically once the action completes successfully.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Capture actor and route context before controller runs (in case a record is deleted during the request)
        $actor = $request->user();
        $method = strtoupper($request->getMethod());
        $isMutation = in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true);
        $meta = $isMutation && $actor !== null ? ActivityLogger::describeAdminRequest($request) : null;

        $response = $next($request);

        if ($meta !== null && $response->getStatusCode() < 400) {
            // Lewati pencatatan bila request ditolak oleh validasi maupun pesan error bisnis
            $hasRejection = $request->hasSession()
                && ($request->session()->has('errors') || $request->session()->has('error'));
            if (! $hasRejection) {
                [$action, $module, $description] = $meta;
                ActivityLogger::record($request, $action, $module, $description, $actor);
            }
        }

        return $response;
    }
}
