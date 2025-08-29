<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;
    // We'll override the sendResetLinkEmail to provide a temporary password flow
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (! $user) {
            return back()->withErrors(['email' => trans('passwords.user')]);
        }

        // Generate a random temporary password
        $temp = Str::random(12);

        // Set the temporary password and mark user to change it on next login
        $user->password = Hash::make($temp);
        $user->must_change_password = true;
        $user->save();

        // Send the temporary password via mail (simple plaintext)
        try {
            Mail::raw("Your temporary password is: {$temp}\nPlease login and set a new password.", function ($m) use ($user) {
                $m->to($user->email)->subject('Temporary password');
            });
        } catch (\Throwable $e) {
            Log::error('Failed to send temporary password to '.$user->email.': '.$e->getMessage());
            return back()->withErrors(['email' => 'Unable to send temporary password at this time.']);
        }

        return back()->with('status', 'A temporary password has been emailed to you.');
    }
}
