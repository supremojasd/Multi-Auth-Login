<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Consider user when is_admin is false or role explicitly set to 'user'
        $isUser = (
            (isset($user->is_admin) && $user->is_admin === false)
            || (isset($user->role) && $user->role === 'user')
            || (! isset($user->is_admin) && (! isset($user->role))) // default to user if flags not present
        );

        if (! $isUser) {
            abort(403);
        }

        return $next($request);
    }
}