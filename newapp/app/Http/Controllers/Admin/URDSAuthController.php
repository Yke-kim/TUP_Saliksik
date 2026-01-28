<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\Lockout;

use App\Models\{
    AuditLog,
    User
};

class URDSAuthController extends Controller
{
    public function showURDSLoginForm()
    {
        return view('logged-pages.urds-pages.urds-login');
    }

    public function urdsLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) { // 5 attempts max
            event(new Lockout($request));
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => 'Too many login attempts. Please try again in ' . $seconds . ' seconds.',
            ])->onlyInput('email');
        }

        $user = User::where('email', $request->email)->first();

        // Ensure we check that a user record exists before accessing properties
        if (!$user || $user->user_role !== 'admin' || !$user->active) {
            RateLimiter::hit($throttleKey);

            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ]);
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            RateLimiter::clear($throttleKey);

            $user = Auth::user();

            if ($user->user_role === 'admin') {
                AuditLog::create([
                    'user_id'        => $user->id,
                    'event'          => 'Admin Logged In',
                    'auditable_type' => User::class,
                    'auditable_id'   => $user->id,
                    'user_agent'     => $request->userAgent(),
                ]);
                return redirect()->route('urds-dashboard');
            }

            Auth::logout();
            return redirect()->route('urds.login.form')->withErrors([
                'email' => 'Access denied. This login page is for administrators only.',
            ]);
        }

        RateLimiter::hit($throttleKey);

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }
}