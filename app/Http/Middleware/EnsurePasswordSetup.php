<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsurePasswordSetup
{
    /**
     * Handle an incoming request.
     * Redirect user to password setup form if must_change_password is true.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->must_change_password) {
            // don't redirect if already on the setup route
            if (! $request->is('password/setup') && ! $request->is('password/setup/*')) {
                return redirect()->route('password.setup');
            }
        }

        return $next($request);
    }
}
