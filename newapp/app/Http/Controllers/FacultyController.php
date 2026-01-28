<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\{
    ResearcherCategories,
    User,
    Research,
    ThematicArea,
    AnnouncementImages,
    CallForProposals,
    SystemManagement
};

use Barryvdh\DomPDF\Facade\Pdf;

class FacultyController extends Controller
{
    // Faculty Pages

    public function facultyLandingPage()
    {
        $user = Auth::user();
        $announcementImages = AnnouncementImages::where('campus_id', $user->campus_id)->get();
        $recentlyCompleted = Research::where('proposal_status_id', 15)
                                        ->with('user.campus', 'proponents') 
                                        ->latest()
                                        ->take(5)
                                        ->get();
        return view('logged-pages.faculty-pages.faculty-dashboard', compact('announcementImages', 'recentlyCompleted')); // Assuming faculty uses the same dashboard view
    }

    public function aboutTab()
    {
        return view('logged-pages.faculty-pages.about-tab');
    }

    public function proposal()
    {
        $user = Auth::user();
        $callForProposal = CallForProposals::where('campus_id', $user->campus_id)->first();
        $callForProposalStatus = $callForProposal ? ($callForProposal->start_date <= now() && $callForProposal->deadline >= now() ? 'Open' : 'Closed') : 'No Active Call for Proposals';
        
        $allSubmissions = Research::where('users_id', $user->id)
            ->whereIn('proposal_status_id', [4,5,6,7,8])
            ->count();
        $allDraft = Research::where('users_id', $user->id)
            ->where('proposal_status_id', 2)
            ->count();
        $allForRevision = Research::where('users_id', $user->id)
            ->where('proposal_status_id', 3)
            ->count();
        $allReconsidered = Research::where('users_id', $user->id)
            ->where('proposal_status_id', 10)
            ->count();
        return view('logged-pages.faculty-pages.proposal-tab', compact('callForProposal', 'callForProposalStatus', 'allSubmissions', 'allDraft', 'allForRevision', 'allReconsidered'));
    }

    public function proposalTemplates()
    {
        $user = Auth::user();
        $drpTemplate = SystemManagement::where('campus_id', $user->campus_id)
            ->where('purpose', 'drp_template')
            ->where('active', true)
            ->first();
        $ppmpTemplate = SystemManagement::where('campus_id', $user->campus_id)
            ->where('purpose', 'ppmp_template')
            ->where('active', true)
            ->first();
        $prTemplate = SystemManagement::where('campus_id', $user->campus_id)
            ->where('purpose', 'pr_template')
            ->where('active', true)
            ->first();

        return view('logged-pages.proposal-pages.proposal-template', compact('drpTemplate', 'ppmpTemplate', 'prTemplate'));
    }

    public function submitProposal($slug = null)
    {
        $user = Auth::user();

        $existingProposal = null;

        if ($slug) {
            $existingProposal = Research::with(['proponents'])
            ->where('slug', $slug)
            ->where('users_id', $user->id)
            ->where('proposal_status_id', 10) 
            ->firstOrFail();
        }

        $callForProposal = CallForProposals::where('campus_id', $user->campus_id)->first();
        if ($callForProposal) {
            $currentDate = now();
            if ($currentDate->lt($callForProposal->start_date) || $currentDate->gt($callForProposal->deadline)) {
                $callForProposalStatus = 'closed';
            }
            else{
                $callForProposalStatus = 'open';
            }
        }  

        $categories = ResearcherCategories::select('id', 'category')
            ->where('active', true)
            ->orderBy('id')
            ->get();
        $projectLeaderCategory = $categories->where('category', 'Project Leader')->first();
        $associateCategory = $categories->where('category', 'Associate Researcher')->first();
        $projectLeaderCategoryId = $projectLeaderCategory->id ?? null;
        $associateCategoryId = $associateCategory->id ?? null;

        $thematicAreas = ThematicArea::select('id','area')
            ->where('campus_id', $user->campus_id)
            ->where('active', true)
            ->orderBy('id')
            ->get();

        $facultyUsers = User::where('user_role', 'faculty')->where('campus_id', $user->campus_id)->get();

        $submissionNote = SystemManagement::where('campus_id', $user->campus_id)
            ->where('purpose', 'submission_note')
            ->where('active', true)
            ->first();

        return view('logged-pages.proposal-pages.submit-proposal', compact('existingProposal', 'callForProposalStatus','categories', 'thematicAreas', 'facultyUsers', 'submissionNote', 'projectLeaderCategoryId', 'associateCategoryId'));
    }

    public function downloadCongratulatoryLetter($slug)
    {
        $authUser = Auth::user();
        
        $research = Research::with(['proponents', 'user'])
            ->where('slug', $slug)
            ->firstOrFail();

        if ($authUser->id !== $research->users_id) {
            abort(403, 'Unauthorized access.');
        }
        
        if (!in_array($research->proposal_status_id, [11,12,13,14,15])) {
            return redirect()->back()->with('error', 'Congratulatory letter is only available for approved proposals.');
        }

        $purposes = [
            'location','tel_no','fax_no','email','website','date_submission',
            'urds_director','urds_esign','vice_pres_urec','urec_esign',
            'footer_pic','c_index_no','c_transaction_id'
        ];

        $researchOwner = $research->user; 

        $systemData = SystemManagement::where('campus_id', $researchOwner->campus_id)
            ->where('active', true)
            ->whereIn('purpose', $purposes)
            ->get()
            ->keyBy('purpose');

        $letterData = [
            'location' => $systemData['location']->content ?? '',
            'tel_no' => $systemData['tel_no']->content ?? '',
            'fax_no' => $systemData['fax_no']->content ?? '',
            'email' => $systemData['email']->content ?? '',
            'website' => $systemData['website']->content ?? '',
            'dateToday'      => $research->date_started ? \Carbon\Carbon::parse($research->date_started)->format('F d, Y') : null,
            'dateOfApproval' => $research->date_started ? \Carbon\Carbon::parse($research->date_started)->format('F d, Y') : null,
            'projectDuration' => $research->duration_months,
            'approvedBudget' => $research->budget,
            'dateOfSubmission' => $systemData['date_submission']->content ?? '',
            'directorSign' => isset($systemData['urds_esign']) ? storage_path('app/public/' . $systemData['urds_esign']->file_path) : '',
            'directorName' => $systemData['urds_director']->content ?? '', 
            'vpSign' => isset($systemData['urec_esign']) ? storage_path('app/public/' . $systemData['urec_esign']->file_path) : '',
            'vpName' => $systemData['vice_pres_urec']->content ?? '',
            'footerPic' => isset($systemData['footer_pic']) ? storage_path('app/public/' . $systemData['footer_pic']->file_path) : '',
            'indexNo' => ($systemData['c_index_no']->content ?? '') . '-' . now()->format('mdY'),
            'transactionId' => ($systemData['c_transaction_id']->content ?? '') . '-' . now()->format('mdY-hiA'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('emails.congratulatory-letter', [
            'proposal' => $research,
            'letterData' => $letterData,
        ]);

        return $pdf->download('Congratulatory_Letter_' . $researchOwner->first_name . '.pdf');
    }

}
