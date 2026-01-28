<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRules;

use Illuminate\Support\Facades\{
    Password,
    Hash
};

use App\Models\{
    AuditLog,
    User
};

class ResetPasswordController extends Controller
{
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'confirmed',
                PasswordRules::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                AuditLog::create([
                    'user_id'        => $user->id,
                    'event'          => 'Password Reset via Email',
                    'auditable_type' => User::class,
                    'auditable_id'   => $user->id,
                    'user_agent'     => $request->userAgent(),
                ]);
            }
            $redirectRoute = 'login';

            if ($user && $user->user_role === 'admin') {
                $redirectRoute = 'urds.login';
            }

            return redirect()->route($redirectRoute)->with('status', __($status));
        }

        return back()->withErrors(['email' => [__($status)]]);
    }
}