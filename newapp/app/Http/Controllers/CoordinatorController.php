<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use App\Models\{
    Research,
    Colleges,
    User,
    ResearchProponent,
    CallForProposals
};


class CoordinatorController extends Controller
{
    // Coordinator Pages
    public function coordinatorDashboard()
    {
        $coordinator = Auth::user();
        $callForProposal = CallForProposals::where('campus_id', $coordinator->campus_id)->first();

        $totalUsers = User::where('user_role', 'faculty')
            ->where('campus_id', $coordinator->campus_id)
            ->where('college_id', $coordinator->college_id)
            ->where('email_verified_at', '!=', NULL)
            ->count();
        
        $pendingUserCount = User::where('user_role', 'faculty')
            ->where('campus_id', $coordinator->campus_id)
            ->where('college_id', $coordinator->college_id)
            ->where('email_verified_at', '!=', NULL)
            ->where('is_user_verified', false)
            ->count(); 
        
        $proposalCount = Research::with('user')
            ->whereHas('user', function ($query) use ($coordinator) {
                $query->where('college_id', $coordinator->college_id)
                    ->where('campus_id', $coordinator->campus_id);
            })
            ->whereIn('proposal_status_id', [4,5])
            ->count();

        $userAccounts = User::where('user_role', 'faculty')
            ->where('campus_id', $coordinator->campus_id)
            ->where('college_id', $coordinator->college_id)
            ->where('email_verified_at', '!=', NULL)
            ->get();

        $totalAccounts = $userAccounts->count();
        $maleCount = $userAccounts->where('sex', 'Male')->count();
        $femaleCount = $userAccounts->where('sex', 'Female')->count();

        $proposalSubmissions = Research::whereBetween('date_submitted', [$callForProposal->start_date, $callForProposal->deadline])
            ->whereIn('proposal_status_id', [4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15])
            ->whereHas('user', function ($query) use ($coordinator) {
                $query->where('campus_id', $coordinator->campus_id)
                ->where('college_id', $coordinator->college_id);
            })
            ->get();

        $proposalStatusSummary = $proposalSubmissions
            ->groupBy('user.college.college_name')
            ->map(function ($group) {
                return [
                    'proposed'     => $group->count(),
                    'in_evaluation'=> $group->whereIn('proposal_status_id', [4,5,6,7,8])->count(),
                    'approved'      => $group->whereIn('proposal_status_id', [11,12,13,14,15])->count(),
                    'reconsidered' => $group->whereIn('proposal_status_id', [9,10])->count(),
                ];
            });

        $returnedProposalCount = Research::with('user')
            ->whereHas('user', function ($query) use ($coordinator) {
                $query->where('campus_id', $coordinator->campus_id)
                ->where('college_id', $coordinator->college_id);        
            })
            ->where('proposal_status_id', 9)
            ->count();

        $researchWithUpdate = Research::with('user')
            ->whereHas('user', function ($query) use ($coordinator) {
                $query->where('college_id', $coordinator->college_id)
                    ->where('campus_id', $coordinator->campus_id);
            })
            ->where('proposal_status_id', 13)
            ->count();
        
        return view('logged-pages.coordinator-pages.coordinator-dashboard', compact('totalUsers', 'pendingUserCount','proposalCount', 'returnedProposalCount', 'researchWithUpdate', 'proposalStatusSummary', 'totalAccounts', 'femaleCount', 'maleCount'));
    }

    public function usersManagementCoordinator()
    {
        $admin = Auth::user();
        if ($admin->user_role !== 'coordinator'|| $admin->is_user_verified === false) {
            abort(403, 'Unauthorized access. Please wait for your account to be verified.');
        }

        $users = User::where('user_role', 'faculty')
            ->where('email_verified_at', '!=', NULL)
            ->where('campus_id', $admin->campus_id)
            ->where('college_id', $admin->college_id)
            ->get();

        return view('user-acc-management.users-management', compact('admin', 'users'));
    }

    public function viewUserAccountCoordinator($slug)
    {
        $admin = Auth::user();
        if ($admin->user_role !== 'coordinator' || $admin->is_user_verified === false) {
            abort(403, 'Unauthorized access.');
        }
        
        $user = User::where('slug', $slug)->firstOrFail();

        if($user->campus_id !== $admin->campus_id && $user->college_id !== $admin->college_id){
            abort(403, 'You do not have permission to access other faculty in other campus or college/department.');
        }
        
        $researches = Research::where('users_id', $user->id)->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
            ->orderBy('date_started', 'asc')
            ->get();

        return view('user-acc-management.user-account', compact('admin', 'user', 'researches'));
    }

    public function coordinatorReports(Request $request)
    {
        $user = Auth::user();
        if ($user->user_role !== 'coordinator' || $user->is_user_verified === false) {
            abort(403, 'Unauthorized access. Please wait for your account to be verified.');
        }
        $route = 'coordinator.export.csv';
        $year = $request->input('year') ?? Carbon::now()->year;
        $colleges = Colleges::where('campus_id', $user->campus_id)->where('id', $user->college_id)->where('active', true)->get();

        $proposalStatusFilter = $request->input('proposal_status');
        $researchStatusFilter = $request->input('research_status');
        $areaFilter = $request->input('area');
        $sexFilter = $request->input('sex');

        $baseQuery = Research::query()
        ->whereHas('user', fn ($query) => $query->where('campus_id', $user->campus_id)
                                                ->where('college_id', $user->college_id));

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
        ->whereHas('user', fn ($query) => $query->where('campus_id', $user->campus_id)->where('college_id', $user->college_id))
        ->whereIn('proposal_status_id', [11, 12, 13, 14, 15])
        ->with('thematic_area')
        ->get()
        ->pluck('thematic_area.area')
        ->unique()
        ->filter();

        // --- Researchers ---
        $researchers = ResearchProponent::whereHas('research.user', function ($query) use ($user, $year) {
            $query->where('campus_id', $user->campus_id)
                ->where('college_id', $user->college_id)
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

        return view('logged-pages.reports-pages.reports', compact('user', 'route', 'researchSubmissions', 'researchProgress', 'researchThematicAreas', 'researchers', 'collegeStatusSummary', 'year', 'allThematicAreas'));
    }
}
