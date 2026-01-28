<?php

namespace App\Http\Controllers\Research;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};
use App\Models\{Research, Files, CallForProposals, Ratings, SystemManagement, RatingLegend, Interpretations, AuditLog};
use Barryvdh\DomPDF\Facade\Pdf;

class ResearchViewController extends Controller
{
    public function viewPendingProposals(Request $request) {
        $view = $request->get('view');
        $user = Auth::user();
        $query = Research::query();
        if ($user->user_role === 'coordinator' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
            ->where('campus_id', $user->campus_id)
            ->where('college_id', $user->college_id))
            ->whereIn('proposal_status_id', [4, 5]);
        } elseif ($user->user_role === 'admin' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
            ->where('campus_id', $user->campus_id))
            ->where('proposal_status_id', 6);
        } else {
            abort(403, 'Unauthorized access. Please wait for your account to be verified.');
        }
        $proposals = $query
            ->with(['user', 'proponents'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.proposal-pages.list-of-proposal', compact('proposals', 'view'));
    }

    public function viewRatedProposals(Request $request) {
        $view = $request->get('view');
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        $proposals = Research::whereHas('user', fn($q) => $q
            ->where('campus_id', $user->campus_id))
            ->whereIn('proposal_status_id', [7, 8])
            ->with(['user', 'proponents'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.proposal-pages.list-of-proposal', compact('proposals', 'view'));
    }

    public function viewReturnedProposals(Request $request) {
        $view = $request->get('view');
        $user = Auth::user();
        if ($user->user_role === 'coordinator' && $user->is_user_verified === false) {
            abort(403, 'Unauthorized access. Please wait for your account to be verified.');
        }
        $proposals = Research::whereHas('user', fn($q) => $q
            ->where('campus_id', $user->campus_id)
            ->where('college_id', $user->college_id))
            ->where('proposal_status_id', 9)
            ->with(['user', 'proponents'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.proposal-pages.list-of-proposal', compact('proposals', 'view'));
    }

    public function showProposal($slug)
    {
        $user = Auth::user();
        $query = Research::query();

        if ($user->user_role === 'faculty' && $user->is_user_verified === true) {
            $query->where('users_id', $user->id)
                ->whereIn('proposal_status_id', [3,4,5,6,7,8,10]);
        } elseif ($user->user_role === 'coordinator' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
                ->where('campus_id', $user->campus_id)
                ->where('college_id', $user->college_id))
                ->whereIn('proposal_status_id', [4,5,9]);
        } elseif ($user->user_role === 'admin' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
                ->where('campus_id', $user->campus_id))
                ->whereIn('proposal_status_id', [6,7,8]);
        } else {
            abort(403, 'Unauthorized access. You do not have access to this proposal');
        }

        $proposal = $query->with(['user', 'proponents.category', 'thematic_area', 'ratings.panelists.panelistThematicAreas'])
            ->where('slug', $slug)
            ->firstOrFail();

        $evaluationNote = SystemManagement::where('campus_id', $user->campus_id)
            ->where('purpose', 'evaluation_note')
            ->where('active', true)
            ->first();
        
        $files = Files::where('research_id', $proposal->id) 
            ->get();

        return view('logged-pages.proposal-pages.view-proposal', compact('evaluationNote', 'proposal', 'files'));
    }

    public function listAllSubmission(Request $request) {
        $view = $request
            ->get('view');
        $proposals = Research::where('users_id', Auth::id())
            ->whereIn('proposal_status_id', [4,5,6,7,8])
            ->with(['user', 'proponents'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.proposal-pages.list-of-proposal', compact('proposals', 'view'));
    }

    public function listForRevision(Request $request) {
        $view = $request->get('view');
        $proposals = Research::where('users_id', Auth::id())
            ->where('proposal_status_id', 3)
            ->with(['user', 'proponents'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.proposal-pages.list-of-proposal', compact('proposals', 'view'));
    }

    public function listReconsidered(Request $request) {
        $view = $request->get('view');
        $proposals = Research::where('users_id', Auth::id())
            ->where('proposal_status_id', 10)
            ->with(['user', 'proponents'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.proposal-pages.list-of-proposal', compact('proposals', 'view'));
    }

    public function listDrafts(Request $request) {
        $view = $request
            ->get('view');
        $proposals = Research::where('users_id', Auth::id())
            ->where('proposal_status_id', 2)
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.proposal-pages.list-of-proposal', compact('proposals', 'view'));
    }

    public function listResearch() {
        $user = Auth::user();
        $query = Research::query();
        if ($user->user_role === 'faculty' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
                ->where('users_id', $user->id))
                ->whereIn('proposal_status_id', [11, 12, 13, 14, 15]);
        } elseif ($user->user_role === 'coordinator' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
                ->where('campus_id', $user->campus_id)
                ->where('college_id', $user->college_id))
                ->whereIn('proposal_status_id', [11, 13, 15]);
        } elseif ($user->user_role === 'admin' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
                ->where('campus_id', $user->campus_id))
                ->whereIn('proposal_status_id', [11, 14, 15]);
        } else {
            abort(403, 'Unauthorized access. Please wait for your account to be verified.');
        }
        $researches = $query
            ->with(['user', 'proponents'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('logged-pages.research-page.list-of-research', compact('researches'));
    }

    public function showResearch($slug)
    {
        $user = Auth::user();
        $query = Research::query();

        if ($user->user_role === 'faculty' && $user->is_user_verified === true) {
            $query->where('users_id', $user->id)
                ->whereIn('proposal_status_id', [11, 12, 13, 14, 15]);
        } elseif ($user->user_role === 'coordinator' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
                ->where('campus_id', $user->campus_id)
                ->where('college_id', $user->college_id)
                ->whereIn('proposal_status_id', [11,13,15]));
        } elseif ($user->user_role === 'admin' && $user->is_user_verified === true) {
            $query->whereHas('user', fn($q) => $q
                ->where('campus_id', $user->campus_id)
                ->whereIn('proposal_status_id', [11,14,15]));
        } else {
            abort(403, 'Unauthorized access. You do not have access to this research.');
        }

        $research = $query->with(['user', 'proponents.category', 'thematic_area'])
            ->where('slug', $slug)
            ->firstOrFail();

        $purposes = [
            'research_contract_template', 
            'progress_report_template', 
            'terminal_report_template'
        ];

        $systemData = SystemManagement::where('campus_id', $user->campus_id)
            ->where('active', true)
            ->whereIn('purpose', $purposes)
            ->get()
            ->keyBy('purpose');

        $files = Files::where('research_id', $research->id)->get();

        return view('logged-pages.research-page.view-research', compact('research', 'files', 'systemData'));
    }

    public function viewFile($slug) {
        $file = Files::with('research.user')->where('slug', $slug)->firstOrFail();
        $user = Auth::user();
        $is_unauthorized = false;
        $unauthorized_message = 'Unauthorized access. You do not have access to this file.';

        // Check Faculty access (must be the owner)
        if ($user->user_role === 'faculty') {
            if ($user->id !== $file->research->users_id) {
                $is_unauthorized = true;
            }
        } 
        // Check Coordinator access (must be in the same college)
        elseif ($user->user_role === 'coordinator') {
            if ($file->research->user->college_id !== $user->college_id || !in_array($file->research->proposal_status_id, [4,5,9,11,13,15])) {
                $is_unauthorized = true;
            }
        } 
        // Check Admin access (must be in the same campus)
        elseif ($user->user_role === 'admin') {
            if ($user->campus_id !== $file->research->user->campus_id || !in_array($file->research->proposal_status_id, [6,7,8,11,14,15])) {
                $is_unauthorized = true;
            }
        }

        if ($is_unauthorized) {
            abort(403, $unauthorized_message);
        }
        
        if (!$file->path || $file->path == '0') {
            abort(404, 'File path corrupted. Please re-upload.');
        }
        $path = storage_path('app/public/' . $file->path);
        if (!file_exists($path)) abort(404, 'File not found on server.');
        
        return response()->file($path);
    }

    public function downloadFile($slug) {
        $file = Files::with('research.user')->where('slug', $slug)->firstOrFail();
        $user = Auth::user();
        $is_unauthorized = false;
        $unauthorized_message = 'Unauthorized access. You do not have access to this file.';

        // Check Faculty access (must be the owner)
        if ($user->user_role === 'faculty') {
            if ($user->id !== $file->research->users_id) {
                $is_unauthorized = true;
            }
        } 
        // Check Coordinator access (must be in the same college)
        elseif ($user->user_role === 'coordinator') {
            if ($file->research->user->college_id !== $user->college_id || !in_array($file->research->proposal_status_id, [4,5,9,11,13,15])) {
                $is_unauthorized = true;
            }
        } 
        // Check Admin access (must be in the same campus)
        elseif ($user->user_role === 'admin') {
            if ($user->campus_id !== $file->research->user->campus_id || !in_array($file->research->proposal_status_id, [6,7,8,11,14,15])) {
                $is_unauthorized = true;
            }
        }

        if ($is_unauthorized) {
            abort(403, $unauthorized_message);
        }
        
        if (!$file->path || $file->path == '0') {
            abort(404, 'File path corrupted. Please re-upload.');
        }

        $path = storage_path('app/public/' . $file->path);
        if (!file_exists($path)) abort(404, 'File not found on server.');
        
        return response()->download($path, $file->original_name);
    }

    public function viewPanelistRating($slug, $ratingSlug) {
        $user = Auth::user();
        if ($user->user_role !== 'admin') abort(403);
        $systemData = SystemManagement::where('campus_id', $user->campus_id)
            ->where('active', true)
            ->get()
            ->keyBy('purpose');
        $proposal = Research::with(['proponents', 'thematic_area', 'user'])
            ->where('slug', $slug)
            ->firstOrFail();
        $rating = Ratings::with(['panelists', 
            'interpretations' => fn($q) => $q
            ->where('campus_id', $user->campus_id)
            ->where('active', true), 
            'criteriaScores.criterias' => fn($q) => $q
            ->where('campus_id', $user->campus_id)])
            ->where('slug', $ratingSlug)
            ->firstOrFail();
        
        if ($user->campus_id !== $proposal->user->campus_id || $rating->research_id !== $proposal->id) abort(403);

        return view('logged-pages.urds-pages.view-panelist-rating', [
            'proposal' => $proposal, 'rating' => $rating,
            'ratingLegend' => RatingLegend::where('campus_id', $user->campus_id)
                ->where('active', true)
                ->orderByDesc('score')
                ->get(),
            'interpretations' => Interpretations::where('campus_id', $user->campus_id)
                ->where('active', true)
                ->orderByDesc('end_range')
                ->get(),
            'systemData' => $systemData,
        ]);
    }

    public function printPanelistRating($slug, $ratingSlug) {
        $user = Auth::user();
        if ($user->user_role !== 'admin') abort(403);
        $systemData = SystemManagement::where('campus_id', $user->campus_id)
            ->where('active', true)
            ->get()
            ->keyBy('purpose');
        $proposal = Research::with(['proponents', 'thematic_area', 'user'])
            ->where('slug', $slug)
            ->firstOrFail();
        $rating = Ratings::with(['panelists', 'interpretations' => fn($q) => $q
            ->where('active', true), 'criteriaScores.criterias' => fn($q) => $q
            ->where('active', true)])
            ->where('slug', $ratingSlug)
            ->firstOrFail();

        if ($user->campus_id !== $proposal->user->campus_id || $rating->research_id !== $proposal->id) abort(403);

        AuditLog::create([
            'user_id' => $user->id, 
            'event' => 'Admin Printed Individual Panelist Rating', 
            'auditable_type' => Ratings::class, 
            'auditable_id' => $rating->id,
            'new_values' => ['panelist' => $rating->panelists->username, 
            'score' => $rating->average_rating]
        ]);
        
        $data = [
            'proposal' => $proposal, 'rating' => $rating,
            'ratingLegend' => RatingLegend::where('campus_id', $user->campus_id)
                ->where('active', true)
                ->orderByDesc('score')
                ->get(),
            'interpretations' => Interpretations::where('campus_id', $user->campus_id)
                ->where('active', true)
                ->orderByDesc('end_range')
                ->get(),
            'systemData' => $systemData, 'imagePath' 
                => public_path('images/tuplogo2.png')
        ];
        return Pdf::loadView('logged-pages.urds-pages.print-panelist-rating', $data)
            ->setPaper('A4', 'portrait')
            ->stream('panelist-rating.pdf');
    }
}