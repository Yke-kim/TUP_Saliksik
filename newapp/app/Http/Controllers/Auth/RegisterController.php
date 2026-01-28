<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Events\Registered;

use App\Rules\Recaptcha;

use App\Models\{
    User,
    AuditLog
};


class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $isAdmin = $request->user_role === 'admin';
        $validated = $request->validate([
            'title'        => ['nullable', 'min:1', 'max:10', 'regex:/^[a-zA-Z. ]+$/'],
            'first_name'   => ['required', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'middle_name'  => ['nullable', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'last_name'    => ['required', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'suffix'       => ['nullable', 'min:1', 'max:10', 'regex:/^[a-zA-Z. ]+$/'],
            'sex'          => ['required'],
            'email'        => ['required', 'email', 'unique:users,email', 'regex:/^[a-z0-9._]+@tup\.edu\.ph$/i'],
            'campus_id'    => ['required', 'exists:campuses,id'],
            'college_id'   => ['nullable', 'exists:colleges,id'],
            'user_role'    => ['required'],
            'password'     => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
            'g-recaptcha-response' => [$isAdmin ? 'nullable': 'required', new Recaptcha], 
        ]);
        
        // Remove the recaptcha token from the array before creating the user
        unset($validated['g-recaptcha-response']);

        $validated['password'] = Hash::make($validated['password']);
        if ($validated['user_role'] === 'admin') {
            $validated['is_user_verified'] = true;
        } else {
            $validated['is_user_verified'] = false;
        }
        $user = User::create($validated);
        AuditLog::create([
            'user_id'        => null,
            'event'          => 'User Registered Account',
            'auditable_type' => User::class,
            'auditable_id'   => $user->id,
            'user_agent'     => $request->userAgent(),
            'new_values'     => [
                'email'     => $user->email,
                'role'      => $user->user_role,
                'campus_id' => $user->campus_id
            ],
        ]);

        // Send email verification notification
        event(new Registered($user));

        return redirect()->route('verification.notice')->with(
            'success',
            'Account created successfully. Please verify your email before logging in.'
        );
    }
}