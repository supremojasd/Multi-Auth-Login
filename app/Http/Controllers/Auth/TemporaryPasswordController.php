<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TemporaryPasswordController extends Controller
{
    // Show form to set a new password (after being given a temporary password)
    public function showSetupForm(Request $request)
    {
        return view('auth.passwords.setup');
    }

    // Handle setting the new password
    public function setup(Request $request)
    {
        $request->validate([
            'password' => ['required','confirmed','min:8'],
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $user->password = Hash::make($request->password);
        $user->must_change_password = false;
        $user->setRememberToken(Str::random(60));
        $user->save();

        // redirect based on role
        if ($user->is_admin || $user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('status','Password updated');
        }

        return redirect()->route('user.dashboard')->with('status','Password updated');
    }
}
