<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    // Default redirect is computed based on the user's role after reset.
    protected $redirectTo = '/home';

    /**
     * Determine where to redirect users after resetting their password.
     *
     * @return string
     */
    protected function redirectTo()
    {
        $user = auth()->user();

        if ($user && ($user->is_admin || $user->role === 'admin')) {
            return route('admin.dashboard');
        }

        return route('user.dashboard');
    }

    /**
     * Override the trait's resetPassword so we can perform extra cleanup
     * after a successful reset (explicitly remove the password_resets row
     * and log the action).
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $password
     * @return void
     */
    protected function resetPassword($user, $password)
    {
        // Set the new password (uses Hashing)
        $user->password = Hash::make($password);

        // rotate the remember token
        $user->setRememberToken(Str::random(60));

        $user->save();

        // Fire the standard PasswordReset event
        event(new PasswordReset($user));

        // Ensure any password reset tokens for this email are removed
        try {
            DB::table('password_resets')->where('email', $user->email)->delete();
        } catch (\Throwable $e) {
            // Log but don't break the user flow
            Log::warning('Failed to clean password_resets for '.$user->email.': '.$e->getMessage());
        }

        // Log the successful reset (audit)
        Log::info('Password reset completed for '.$user->email.' and reset token(s) removed.');

        // Login the user
        $this->guard()->login($user);
    }
}
