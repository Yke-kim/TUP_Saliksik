<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;

class EmailVerificationController extends Controller
{
    // Show verification notice (after registration)
    public function notice()
    {
        return view('auth.email-verify');
    }

    // Handle verification when clicking the email link (safe for logged-out users)
    public function verify(Request $request, $id, $hash)
    {
        $user = User::find($id);

        if (! $user) {
            abort(404, 'User not found.');
        }

        //  Validate the hash to ensure the link is legitimate
        if (! hash_equals(sha1($user->getEmailForVerification()), (string) $hash)) {
            abort(403, 'Invalid or expired verification link.');
        }

        //  If already verified
        if ($user->hasVerifiedEmail()) {
            // Optionally log them in again if not authenticated
            if (! Auth::check()) {
                Auth::login($user);
            }
            return redirect()->route('verification.verified');
        }

        //  Mark as verified and log them in automatically
        $user->markEmailAsVerified();
        Auth::login($user);

        return redirect()->route('verification.verified');
    }

    // Handle the "Already Verified? Continue" button
    public function check()
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            // Redirect depending on role after successful verification
            if ($user->user_role === 'faculty') {
                return redirect()->route('faculty-dashboard')
                    ->with('success', 'Welcome! Your email is verified and pending coordinator approval.');
            }
            if ($user->user_role === 'coordinator') {
                return redirect()->route('coordinator-dashboard')
                    ->with('success', 'Welcome! Your email is verified and pending admin approval.');
            }
            if ($user->user_role === 'admin') {
                return redirect()->route('urds-dashboard')
                    ->with('success', 'Welcome back Admin! Your email is verified.');
            }

            return redirect()->route('home');
        }

        return back()->with('error', '❌ Your email is not yet verified. Please check your inbox.');
    }

    // Resend verification email
    public function resend(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', '📧 Verification link has been resent to your email.');
    }
}
