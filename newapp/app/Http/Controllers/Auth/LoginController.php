<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{
    Auth,
    RateLimiter
};
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

use App\Models\{
    AuditLog,
    User
};



class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login-register.login');
    }

    public function login(Request $request)
    {
        // 1. Validate Inputs first
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) { //Lock the account after 5 failed attempts.
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => 'Too many login attempts. Please try again in ' . $seconds . ' seconds.',
            ]);
        }

        // Check if the user is an admin or inactive
        $user = User::where('email', $request->email)->first();
        if ($user && ($user->user_role === 'admin' || !$user->active)) {
            
            RateLimiter::hit($throttleKey, 60);
            //Audit Log (Failed Login)
            $roleLabel = ucfirst($user->user_role); 

            AuditLog::create([
                'user_id'        => $user->id,
                'event'          => "{$roleLabel} Failed Login (Admin/Inactive Restriction)",
                'auditable_type' => User::class,
                'auditable_id'   => $user->id,
                'user_agent'     => $request->userAgent(),
            ]);
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        if (Auth::attempt($credentials)) {
            RateLimiter::clear($throttleKey);

            $request->session()->regenerate();
            $user = Auth::user();
            $roleLabel = ucfirst($user->user_role);
            AuditLog::create([
                'user_id'        => $user->id,
                'event'          => "{$roleLabel} Logged In",
                'auditable_type' => User::class,
                'auditable_id'   => $user->id,
                'user_agent'     => $request->userAgent(),
            ]);
            // Email verification check
            if ($user->user_role !== 'admin' && ! $user->hasVerifiedEmail()) {
                return redirect()
                    ->route('verification.notice')
                    ->with('error', 'Please verify your email before continuing.');
            }
    
            // Redirect users based on role
            if ($user->user_role === 'admin') {
                return redirect()->route('urds-dashboard');
            }
            if ($user->user_role === 'coordinator') {
                return redirect()->route('coordinator-dashboard');
            } 
            if ($user->user_role === 'faculty') {
                return redirect()->route('faculty-dashboard');
            }
        }

        RateLimiter::hit($throttleKey, 60); // Lock for 60 seconds if limit reached
        AuditLog::create([ //Audit Log (Wrong Credentials)
            'user_id'        => null,
            'event'          => 'Failed Login Attempt',
            'auditable_type' => User::class, 
            'auditable_id'   => 0, 
            'old_values'     => ['email_attempted' => $request->email],
            'user_agent'     => $request->userAgent(),
        ]);
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }    

    public function logout(Request $request)
    {
        $user = Auth::user();
        $userRole = Auth::user()->user_role; // Get the user's role BEFORE logging out
        if ($user) {
            $roleLabel = ucfirst($user->user_role);

            AuditLog::create([
                'user_id'        => $user->id,
                'event'          => "{$roleLabel} Logged Out",
                'auditable_type' => User::class,
                'auditable_id'   => $user->id,
                'user_agent'     => $request->userAgent(),
            ]);
        }
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($userRole === 'admin') {
            // Redirect URDS admin to the urds.login route
            return redirect()->route('urds.login');
        }
        // Default redirect for faculty/coordinator
        return redirect()->route('home');
    }
}
