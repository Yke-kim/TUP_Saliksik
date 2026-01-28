<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

use Illuminate\Support\Facades\{
    Auth,
    Hash,
    Storage
};
use App\Models\{
    AuditLog,
    User,
    Research
};

class CommonPageController extends Controller
{
    // Common Pages

    public function notifications()
    {
        return view('logged-pages.common-pages.notifications-tab');
    }

    public function myAccount()
    {
        $user = Auth::user();
        $researches = Research::where('users_id', $user->id)->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
            ->orderBy('date_started', 'asc')
            ->get();
        
        
        return view('logged-pages.common-pages.my-account-tab', compact('user', 'researches'));
    }
    
    public function accountSettings()
    {
        return view('logged-pages.common-pages.account-settings');
    }

    //Update Photo and Account Info
    public function updateAccount(Request $request)
    {
        $request->validate([
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'first_name'    => 'required|string|max:30',
            'middle_name'   => 'nullable|string|max:30',
            'last_name'     => 'required|string|max:30',
            'title'         => 'nullable|string|max:10',
            'suffix'        => 'nullable|string|max:10',
        ]);

        $user = Auth::user();
        $changes = [];

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $path;
            $changes[] = 'Profile Photo';
        }

        $fields = ['first_name', 'middle_name', 'last_name', 'title', 'suffix'];
        $oldValues = $user->only($fields);
        $newValues = $request->only($fields);
        
        if ($oldValues != $newValues) {
            $user->fill($newValues);
            $changes[] = 'Profile Details';
        }

        if (!empty($changes)) {
            $user->save();

            $roleLabel = ucfirst($user->user_role);
            AuditLog::create([
                'user_id'        => $user->id,
                'event'          => "{$roleLabel} Updated " . implode(' & ', $changes),
                'auditable_type' => User::class,
                'auditable_id'   => $user->id,
                'user_agent'     => $request->userAgent(),
                'old_values'     => $oldValues,
                'new_values'     => $newValues,
            ]);
        }

        return back()->with('success', 'Account settings updated successfully.');
    }
    
    //  update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols()
            ],
        ]);

        $user = Auth::user();
        // Verify old password before updating
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => '❌ The current password is incorrect.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();
        $roleLabel = ucfirst($user->user_role);
        AuditLog::create([
            'user_id'        => $user->id,
            'event'          => "{$roleLabel} Changed Password",
            'auditable_type' => User::class,
            'auditable_id'   => $user->id,
            'user_agent'     => $request->userAgent(),
        ]);
        return back()->with('success', 'Password updated successfully.');
    }
}
