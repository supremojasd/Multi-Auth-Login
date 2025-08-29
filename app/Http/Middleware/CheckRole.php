<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     * Accepts either a comma-separated list (from middleware param) or variadic roles.
     * Examples in routes: 'check.role:admin' or 'check.role:admin,user'
     */
    public function handle(Request $request, Closure $next, $roles = null)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Normalize roles to array
        if (is_array($roles)) {
            $allowed = $roles;
        } else {
            $allowed = array_filter(array_map('trim', explode(',', (string) $roles)));
        }

        // If no roles specified, allow
        if (empty($allowed)) {
            return $next($request);
        }

        $userRole = $user->role ?? null;
        $isAdminFlag = isset($user->is_admin) ? (bool) $user->is_admin : null;

        foreach ($allowed as $role) {
            // admin role checks: explicit flag or role string
            if ($role === 'admin' && $isAdminFlag === true) {
                return $next($request);
            }

            if ($userRole && $userRole === $role) {
                return $next($request);
            }

            // treat 'user' role as default when is_admin is false or when neither flag/role exist
            if ($role === 'user') {
                if ($userRole === 'user') {
                    return $next($request);
                }

                if ($isAdminFlag === false) {
                    return $next($request);
                }

                if ($isAdminFlag === null && $userRole === null) {
                    // no role columns exist; default to allowing user
                    return $next($request);
                }
            }
        }

        abort(403);
    }
}
