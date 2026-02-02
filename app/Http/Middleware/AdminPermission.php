<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Get permission defined on route
        $permission = $request->route()?->getAction('permission');

        // If route does NOT require permission → allow
        if (!$permission) {
            return $next($request);
        }

        // Not logged in (extra safety)
        if (!auth('admin')->check()) {
            abort(401);
        }

        // Permission check
        if (!auth('admin')->user()->can($permission)) {

            // AJAX
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized access'
                ], 403);
            }

            // Normal request
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
