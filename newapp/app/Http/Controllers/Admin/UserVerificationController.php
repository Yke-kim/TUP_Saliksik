<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Models\{
    User,
    Notification,
};

class UserVerificationController extends Controller
{
    public function showPendingUsers()
    {
        $actor = Auth::user();
        $role  = $actor->user_role;

        $query = User::with(['campus', 'college'])
            ->where('is_user_verified', false)
            ->where('email_verified_at', '!=', null);

        if ($role === 'admin' && $actor->is_user_verified === true) {
            $users = $query->where('user_role', 'coordinator')
                ->where('campus_id', $actor->campus_id)
                ->get();
        } elseif ($role === 'coordinator' && $actor->is_user_verified === true) {
            $users = $query->where('user_role', 'faculty')
                ->where('campus_id', $actor->campus_id)
                ->where('college_id', $actor->college_id)
                ->get();
        } else {
            abort(403, 'Unauthorized access. Please wait for your account to be verified.');
        }

        return view('user-acc-management.pending', compact('users'));
    }

    public function verifyUser($id)
    {
        $verifier = Auth::user();
        $user = User::findOrFail($id);

        // Ensure verifier is eligible
        if (! $verifier->hasVerifiedEmail()) {
            abort(403, 'You must verify your email before verifying other users.');
        }

        if (! $verifier->is_user_verified) {
            abort(403, 'Your account must be verified before verifying others.');
        }

        $verifierRole = $verifier->user_role;
        $targetRole = $user->user_role;

        /**
         * ADMIN → Verify COORDINATOR
         */
        if ($verifierRole === 'admin' && $targetRole === 'coordinator') {
            $user->is_user_verified = true;
            $user->user_verified_by = $verifier->id;
            $user->user_verified_at = now();
            $user->save();

            // Notify coordinator
            Notification::create([
                'title' => 'Coordinator Account Verified',
                'content' => "Your coordinator account has been verified by the URDS. You may now manage research proposals and faculty under your college.",
                'datetime' => now(),
                'sender_id' => $verifier->id,
                'receiver_id' => $user->id,
            ]);

            // Notify faculty under the same college
            $facultyMembers = User::where('college_id', $user->college_id)
                ->where('campus_id', $user->campus_id)
                ->where('user_role', 'faculty')
                ->where('is_user_verified', true)
                ->get();

            foreach ($facultyMembers as $faculty) {
                Notification::create([
                    'title' => 'New Coordinator Verified',
                    'content' => "Coordinator {$user->first_name} {$user->last_name} has been verified for your college.",
                    'datetime' => now(),
                    'sender_id' => $verifier->id,
                    'receiver_id' => $faculty->id,
                ]);
            }

            return back()->with('success', "Coordinator {$user->first_name} verified successfully.");

        } /**
         * COORDINATOR → Verify FACULTY
         */
        elseif ($verifierRole === 'coordinator' && $targetRole === 'faculty') {
            if ($verifier->campus_id !== $user->campus_id || $verifier->college_id !== $user->college_id) {
                abort(403, 'You can only verify faculty within your campus and college.');
            }

            $user->is_user_verified = true;
            $user->user_verified_by = $verifier->id;
            $user->user_verified_at = now();
            $user->save();

            // Notify faculty
            Notification::create([
                'title' => 'Faculty Account Verified',
                'content' => "Your faculty account has been verified by Coordinator {$verifier->first_name}. You can now submit and manage research proposals.",
                'datetime' => now(),
                'sender_id' => $verifier->id,
                'receiver_id' => $user->id,
            ]);

            // Notify URDS
            $urds = User::where('user_role', 'admin')->where('campus_id', $verifier->campus_id)->where('active', true)->first();
            if ($urds) {
                Notification::create([
                    'title' => 'New Faculty Verified',
                    'content' => "Coordinator {$verifier->first_name} verified faculty member {$user->first_name} {$user->last_name} from {$verifier->college->college_name}.",
                    'datetime' => now(),
                    'sender_id' => $verifier->id,
                    'receiver_id' => $urds->id,
                ]);
            }

            return back()->with('success', "Faculty {$user->first_name} verified successfully.");
        }

        abort(403, 'Unauthorized verification attempt.');
    }
}
