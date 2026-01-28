<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\{
    User, 
    Research, 
    AuditLog
};

class URDSUserManagementController extends Controller
{
    public function usersManagementURDS()
    {
        $admin = Auth::user();
        if ($admin->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $users = User::whereIn('user_role', ['admin', 'coordinator', 'faculty'])
            ->where('id', '!=', $admin->id)
            ->where('email_verified_at', '!=', NULL)
            ->where('campus_id', $admin->campus_id)
            ->get();

        return view('user-acc-management.users-management', compact('admin', 'users'));
    }

    public function viewUserAccountURDS($slug)
    {
        $admin = Auth::user();
        if ($admin->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        $user = User::where('slug', $slug)->firstOrFail();

        if($user->campus_id !== $admin->campus_id) {
            abort(403, 'You do not have permission to access other users in other campus.');
        }
        
        $researches = Research::where('users_id', $user->id)->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
            ->orderBy('date_started', 'asc')
            ->get();

        return view('user-acc-management.user-account', compact('admin', 'user', 'researches'));
    }

    public function userManagementAction(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        $section = $request->input('section');

        switch ($section) {
            // status
            case 'status' :
                $account = User::findOrFail($id);

                // Toggle active column
                $account->active = !$account->active;
                $account->save();
                $targetRole = ucfirst($account->user_role);
                $remarks = $request->input('remarks');
                AuditLog::create([
                    'user_id'        => Auth::id(),
                    'event'          => $account->active ? "Admin Activated {$targetRole}" : "Admin Deactivated {$targetRole}",
                    'auditable_type' => User::class,
                    'auditable_id'   => $account->id,
                    'user_agent'     => $request->userAgent(),
                    'new_values'     => [
                        'account_name' => $account->first_name . ' ' . $account->last_name,
                        'remarks'      => $remarks
                    ],
                ]);
                return back()->with('success', 
                    $account->active 
                    ? "✅ $account->first_name $account->last_name account activated successfully!" 
                    : "❌ $account->first_name $account->last_name account deactivated successfully!"
                );
                break;
        }
    }
}