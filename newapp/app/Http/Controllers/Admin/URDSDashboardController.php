<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\{
    CallForProposals,
    User,
    Research,
    Colleges,
    ResearchProponent
};

class URDSDashboardController extends Controller
{
    public function urdsDashboard()
    {
        $admin = Auth::user();

        $callForProposal = CallForProposals::where('campus_id', $admin->campus_id)->first();

        // Handle case where no call for proposal exists yet to prevent crash
        if(!$callForProposal) {
             $status = 'Closed'; // Default or handle appropriately
        } else {
             $status = $callForProposal->start_date <= now() && $callForProposal->deadline >= now() ? 'Ongoing' : 'Closed';
        }

        $totalUsers = User::whereIn('user_role', ['admin', 'coordinator', 'faculty'])
            ->where('id', '!=', $admin->id)
            ->where('email_verified_at', '!=', NULL)
            ->where('campus_id', $admin->campus_id)
            ->count();
            
        $pendingCoordinatorCount = User::where('user_role', 'coordinator')
            ->where('campus_id', $admin->campus_id)
            ->where('email_verified_at', '!=', NULL)
            ->where('is_user_verified', false)
            ->count(); 

        $proposalCount = Research::with('user')
            ->whereHas('user', function ($query) use ($admin) {
                $query->where('campus_id', $admin->campus_id);
            })
            ->where('proposal_status_id', 6)
            ->count();

        // Logic dependent on callForProposal existing
        if ($callForProposal) {
            $proposalSubmissions = Research::whereBetween('date_submitted', [$callForProposal->start_date, $callForProposal->deadline])
                ->whereIn('proposal_status_id', [4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15])
                ->whereHas('user', function ($query) use ($admin) {
                    $query->where('campus_id', $admin->campus_id);
                })
                ->get();
        } else {
            $proposalSubmissions = collect([]);
        }

        $proposalStatusSummary = $proposalSubmissions
            ->groupBy('user.campus.campus_name')
            ->map(function ($group) {
                return [
                    'proposed'     => $group->count(),
                    'in_evaluation'=> $group->whereIn('proposal_status_id', [4,5,6,7,8])->count(),
                    'approved'      => $group->whereIn('proposal_status_id', [11,12,13,14,15])->count(),
                    'reconsidered' => $group->whereIn('proposal_status_id', [9, 10])->count(),
                ];
            });

        $usersPerCollege = User::whereIn('user_role', ['admin', 'coordinator', 'faculty'])
            ->where('id', '!=', $admin->id)
            ->where('campus_id', $admin->campus_id)
            ->where('email_verified_at', '!=', NULL)
            ->get()
            ->groupBy(function ($user) {
                return $user->college ? $user->college->college_name : 'Admin';
            })
            ->map(function ($group) {
                return $group->count();
            });
        
        $proposalResearchColloquium = Research::with('user')
            ->whereHas('user', function ($query) use ($admin) {
                $query->where('campus_id', $admin->campus_id);
            })
            ->whereIn('proposal_status_id', [7, 8])
            ->count();

        $researchWithUpdate = Research::with('user')
            ->whereHas('user', function ($query) use ($admin) {
                $query->where('campus_id', $admin->campus_id);
            })
            ->where('proposal_status_id', 14)
            ->count();

        return view('logged-pages.urds-pages.urds-dashboard', compact('status', 'callForProposal', 'totalUsers', 'pendingCoordinatorCount', 'proposalCount', 'proposalStatusSummary', 'usersPerCollege', 'proposalResearchColloquium', 'researchWithUpdate'));
    }

    public function urdsReports(Request $request)
    {
        $user = Auth::user();
        $route = 'urds.export.csv';
        $year = $request->input('year') ?? Carbon::now()->year;
        $colleges = Colleges::where('campus_id', $user->campus_id)->where('active', true)->get();

        $proposalStatusFilter = $request->input('proposal_status');
        $researchStatusFilter = $request->input('research_status');
        $areaFilter = $request->input('area');
        $sexFilter = $request->input('sex');

        $baseQuery = Research::query()
        ->whereHas('user', fn ($query) => $query->where('campus_id', $user->campus_id));

        // Research Submissions
        $researchSubmissionsQuery = (clone $baseQuery)
        ->whereYear('date_submitted', $year)
        ->whereIn('proposal_status_id', [9, 10, 11, 12, 13, 14, 15]);

        if ($proposalStatusFilter) {
            $researchSubmissionsQuery->where(function ($query) use ($proposalStatusFilter) {
                if ($proposalStatusFilter === 'approved') {
                    $query->whereIn('proposal_status_id', [11, 12, 13, 14, 15]);
                } elseif ($proposalStatusFilter === 'reconsidered') {
                    $query->whereIn('proposal_status_id', [9,10]);
                }
            });
        }
        $researchSubmissions = $researchSubmissionsQuery->get();

        // Research Progress & Thematic Areas 
        $researchProgressQuery = (clone $baseQuery)
            ->whereYear('date_started', $year)
            ->whereIn('proposal_status_id', [11, 12, 13, 14, 15]);

        if ($researchStatusFilter) {
            $researchProgressQuery->where(function ($query) use ($researchStatusFilter) {
                if ($researchStatusFilter === 'ongoing') {
                    $query->whereIn('proposal_status_id', [11, 12, 13, 14]);
                } elseif ($researchStatusFilter === 'completed') {
                    $query->where('proposal_status_id', 15);
                }
            });
        }

        if ($areaFilter) {
            $researchProgressQuery->whereHas('thematic_area', fn($q) => $q->where('area', $areaFilter));
        }
        $researchProgress = $researchProgressQuery->get();
        $researchThematicAreas = $researchProgress;

        $allThematicAreas = Research::query()
        ->whereYear('date_started', $year) 
        ->whereHas('user', fn ($query) => $query->where('campus_id', $user->campus_id))
        ->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
        ->with('thematic_area')
        ->get()
        ->pluck('thematic_area.area')
        ->unique()
        ->filter();

        // --- Researchers ---
        $researchers = ResearchProponent::whereHas('research.user', function ($query) use ($user, $year) {
            $query->where('campus_id', $user->campus_id)
                ->whereYear('research.date_started', $year)
                ->whereIn('research.proposal_status_id', [11, 12, 13, 14, 15]);
        })
        ->when($sexFilter, fn($q) => $q->where('sex', ucfirst($sexFilter)))
        ->get()
        ->groupBy('name')
        ->map(function ($group) {
            $first = $group->first();
            return (object) [
                'name' => $first->name,
                'sex' => $first->sex,
            ];
        });

        $collegeStatusSummary = $researchSubmissions
            ->groupBy('user.college.college_name')
            ->map(function ($group) {
                return [
                    'proposed'     => $group->count(),
                    'ongoing'      => $group->whereIn('proposal_status_id', [11,12,13,14])->count(),
                    'completed'    => $group->where('proposal_status_id', 15)->count(),
                    'reconsidered' => $group->whereIn('proposal_status_id', [9,10])->count(),
                ];
            });

        return view('logged-pages.reports-pages.reports', compact('user', 'route', 'colleges', 'researchSubmissions', 'researchProgress', 'researchThematicAreas', 'researchers', 'year', 'collegeStatusSummary', 'allThematicAreas'));
    }
}