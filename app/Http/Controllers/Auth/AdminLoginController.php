<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class AdminLoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/admin/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.admin_login');
    }

    /**
     * After login, ensure the user is an admin. If not, logout and show error.
     */
    protected function authenticated(Request $request, $user)
    {
        if (! ((isset($user->is_admin) && $user->is_admin) || (isset($user->role) && $user->role === 'admin'))) {
            Auth::logout();
            return redirect()->route('admin.login')->withErrors(['email' => 'You are not authorized as admin.']);
        }

        return redirect($this->redirectTo);
    }
}
