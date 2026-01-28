<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\{
    Auth, 
    Hash
};

use App\Models\{
    Panelists, 
    Campuses, 
    ThematicArea, 
    AuditLog, 
    Ratings, 
    SystemManagement
};

class URDSPanelistController extends Controller
{
    public function listPanelist()
    {
        $admin = Auth::user();
        $panelists = Panelists::with(['creator', 'panelistThematicAreas', 'campus'])
            ->where('campus_id', $admin->campus_id)
            ->orderByDesc('active')
            ->orderByDesc('updated_at')
            ->get();
        return view('logged-pages.urds-pages.panelists', compact('admin', 'panelists'));
    }

    public function addPanelist()
    {
        $user = Auth::user(); 
        $userCampusId = $user->campus_id; 

        $campus = Campuses::select('id', 'campus_name')->find($userCampusId);

        $panelistThematicAreas = ThematicArea::select('id','area')
            ->where('campus_id', $user->campus_id)
            ->where('active', true)
            ->orderBy('id')
            ->get();

        return view('logged-pages.urds-pages.add-panelists', compact('campus', 'panelistThematicAreas'));
    }

    public function storePanelist(Request $request)
    {
        $user = Auth::user();

        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validatedData = $request->validate([
            'first_name'        => ['required', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'middle_name'       => ['nullable', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'last_name'         => ['required', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'campus_id'         => ['required', 'exists:campuses,id'],
            'panelist_thematic_area_ids'  => ['required', 'array', 'min:1'],
            'panelist_thematic_area_ids.*'=> ['exists:thematic_area,id'],
            'username'          => ['required'],
            'password'          => ['required'],
        ]);

        $baseUsername = $validatedData['username'];
        $uniqueUsername = $baseUsername;
        $counter = 1;

        while (Panelists::where('username', $uniqueUsername)->exists()) {
            $uniqueUsername = $baseUsername . $counter;
            $counter++;
        }

        $usernameChanged = $uniqueUsername !== $baseUsername;

        $panelist = Panelists::create([
            'first_name'        => $validatedData['first_name'],
            'middle_name'       => $validatedData['middle_name'] ?? null,
            'last_name'         => $validatedData['last_name'],
            'campus_id'         => $validatedData['campus_id'],
            'username'          => $uniqueUsername,
            'password'          => $validatedData['password'], 
            'created_by'        => $user->id,
        ]);
        
        AuditLog::create([
            'user_id'        => $user->id,
            'event'          => 'Admin Created Panelist Account',
            'auditable_type' => Panelists::class,
            'auditable_id'   => $panelist->id,
            'new_values'     => ['username' => $uniqueUsername],
        ]);

        $panelist->panelistThematicAreas()->attach($validatedData['panelist_thematic_area_ids']);

        $message = $usernameChanged
            ? 'Username already existed. A unique username has been generated automatically.'
            : 'Research Panelist account created successfully.';

        return redirect()->route('list.panelist')->with('success', $message);
    }

    public function editPanelist($slug)
    {
        $panelist = Panelists::with(['campus', 'panelistThematicAreas'])->where('slug', $slug)->firstOrFail();
        $user = Auth::user();
        $userCampusId = $user->campus_id; 

        $campus = Campuses::select('id', 'campus_name')->find($userCampusId);
        $panelistThematicAreas = ThematicArea::select('id','area')
            ->where('campus_id', $user->campus_id)
            ->where('active', true)
            ->orderBy('id')
            ->get();

        return view('logged-pages.urds-pages.add-panelists', compact('panelist', 'campus', 'panelistThematicAreas'));
    }

    public function updatePanelist(Request $request, $slug)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $panelist = Panelists::where('slug', $slug)->firstOrFail();

        $validatedData = $request->validate([
            'first_name'        => ['required', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'middle_name'       => ['nullable', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'last_name'         => ['required', 'min:1', 'max:30', 'regex:/^[a-zA-Z0-9. ]+$/'],
            'campus_id'         => ['required', 'exists:campuses,id'],
            'panelist_thematic_area_ids' => ['required', 'array', 'min:1'],
            'panelist_thematic_area_ids.*' => ['exists:thematic_area,id'],
            'username'          => ['required'],
            'password'          => ['nullable'],
        ]);

        $baseUsername = $validatedData['username'];
        $uniqueUsername = $baseUsername;
        $counter = 1;

        while (
            Panelists::where('username', $uniqueUsername)
            ->where('id', '!=', $panelist->id)
            ->exists()
        ) {
            $uniqueUsername = $baseUsername . $counter;
            $counter++;
        }

        $usernameChanged = $uniqueUsername !== $baseUsername;

        $panelist->update([
            'first_name' => $validatedData['first_name'],
            'middle_name' => $validatedData['middle_name'] ?? null,
            'last_name' => $validatedData['last_name'],
            'campus_id' => $validatedData['campus_id'],
            'username' => $uniqueUsername,
            'password' => !empty($validatedData['password']) ? $validatedData['password'] : $panelist->password,
        ]);

        $panelist->panelistThematicAreas()->sync($validatedData['panelist_thematic_area_ids']);
        
        AuditLog::create([
            'user_id'        => Auth::id(),
            'event'          => 'Admin Updated Panelist Account',
            'auditable_type' => Panelists::class,
            'auditable_id'   => $panelist->id,
            'user_agent'     => $request->userAgent(),
            'new_values'     => [
                'username' => $uniqueUsername,
                'expertise_areas' => $validatedData['panelist_thematic_area_ids'] 
            ],
        ]);

        $message = $usernameChanged
            ? 'Username already existed. A unique username has been generated automatically.'
            : 'Research Panelist account updated successfully.';

        return redirect()->route('list.panelist')->with('success', $message);
    }

    public function toggleStatus(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        $section = $request->input('section');

        if ($section == 'panelist') {
            $panelist = Panelists::findOrFail($id);

            $panelist->active = !$panelist->active;
            $panelist->save();
            AuditLog::create([
                'user_id'        => Auth::id(),
                'event'          => $panelist->active ? 'Admin Activated Panelist' : 'Admin Deactivated Panelist',
                'auditable_type' => Panelists::class,
                'auditable_id'   => $panelist->id,
                'user_agent'     => $request->userAgent(),
                'new_values'     => [
                    'panelist_name' => $panelist->first_name . ' ' . $panelist->last_name
                ],
            ]);
            return back()->with('success', 
                $panelist->active 
                ? '✅ Panelist account activated successfully!' 
                : '❌ Panelist account deactivated successfully!'
            );
        }
        
        return back()->with('error', 'Invalid section for Panelist Controller.');
    }

    public function printPanelistList(Request $request)
    {
        $admin = Auth::user();
        if ($admin->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate(['password' => 'required|string']);

        if (!Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['password' => 'Incorrect password. Access denied.']);
        }

        $panelists = Panelists::where('campus_id', $admin->campus_id)
            ->where('active', true)
            ->with(['panelistThematicAreas', 'campus'])
            ->get();

        $pdf = Pdf::loadView('logged-pages.urds-pages.print-panelist-list', ['panelists' => $panelists]);

        AuditLog::create([
            'user_id'        => $admin->id,
            'event'          => 'Admin Printed Panelist Master List (Credentials)',
            'auditable_type' => Panelists::class,
            'auditable_id'   => 0,
            'user_agent'     => $request->userAgent(),
        ]);

        $filename = $admin->campus->campus_name . '_Panelist_Accounts_Research_Colloquium_' . now()->format('Y') . '.pdf';
        return $pdf->stream($filename);
    }

    public function panelistRatingsForPrinting()
    {
        $admin = Auth::user();
        if ($admin->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $currentYear = date('Y');

        $panelists = Panelists::where('campus_id', $admin->campus_id)
            ->where('active', true)
            ->with([
                'panelistThematicAreas',
                'ratings' => function ($query) use ($currentYear) {
                    $query->whereYear('created_at', $currentYear);
                }
            ])
            ->get();

        $numberOfThisYearsRatedProposals = $panelists->mapWithKeys(function ($panel) {
            return [$panel->id => $panel->ratings->count()];
        });

        // Retrieving system data for footer/headers in print
        $purposes = ['submission_note', 'evaluation_note', 'drp_template','ppmp_template','pr_template','location','tel_no','fax_no','email','website','index_no','issue_no','direction','chairman_of_judges','urds_director'];
        $systemData = SystemManagement::where('campus_id', $admin->campus_id)
            ->where('active', true)
            ->whereIn('purpose', $purposes)
            ->get()
            ->keyBy('purpose');

        return view('logged-pages.urds-pages.list-panelist-with-ratings', compact('admin', 'panelists', 'numberOfThisYearsRatedProposals', 'systemData'));
    }

    public function displayPanelistRatingsForPrinting($slug)
    {
        $admin = Auth::user();
        $panelist = Panelists::where('slug', $slug)->firstOrFail();
        if ($admin->user_role !== 'admin' || $panelist->campus_id !== $admin->campus_id) {
            abort(403, 'Unauthorized action.');
        }

        $ratings = Ratings::where('panelist_id', $panelist->id)
            ->with(['research', 'research.user'])
            ->get();
        
        return view('logged-pages.urds-pages.panelist-ratings-for-printing', compact('panelist', 'ratings'));
    }
}