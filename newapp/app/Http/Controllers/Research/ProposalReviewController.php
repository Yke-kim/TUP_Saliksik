<?php

namespace App\Http\Controllers\Research;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\{
    Auth, 
    Storage, 
    Mail
};

use App\Models\{
    Research, 
    Files, 
    Remarks, 
    AuditLog, 
    User, 
    Notification, 
    Ratings, 
    SystemManagement, 
    RatingLegend, 
    Interpretations
};

use App\Mail\ProposalStatusMail;
use Barryvdh\DomPDF\Facade\Pdf;

class ProposalReviewController extends Controller
{
    // Coordinator Decision
    public function submitMarkForProposal(Request $request, $slug)
    {
        $proposal = Research::where('slug', $slug)->firstOrFail();
        $oldStatus = $proposal->proposal_status_id;
        $request->validate([
            'required_file1' => 'nullable|mimes:pdf|max:50000',
            'required_file2' => 'nullable|mimes:pdf|max:50000',
            'remark' => 'nullable|string',
        ]);

        if ($proposal->proposal_status_id === 4) {
            foreach ([['file' => 'required_file1', 'purpose' => 'similarity_check'], ['file' => 'required_file2', 'purpose' => 'ai_check']] as $f) {
                if($request->hasFile($f['file'])){
                    $this->handleFileUpload($proposal, $request->file($f['file']), $f['purpose']);
                }
            }
        } elseif ($proposal->proposal_status_id === 5) {
            Remarks::where('research_id', $proposal->id)->delete();
            if ($request->hasFile('required_file1')) 
                $this->handleFileUpload($proposal, $request->file('required_file1'), 'similarity_check');
            if ($request->hasFile('required_file2')) 
                $this->handleFileUpload($proposal, $request->file('required_file2'), 'ai_check');
        }

        $action = $request->action;
        $sender = Auth::user();

        if ($request->filled('remark')) {
            Remarks::updateOrCreate(
                ['research_id' => $proposal->id], 
                ['remark' => $request->remark]);
        }

        if ($action === 'approve') {
            $proposal->proposal_status_id = 6;
            $notifTitle = 'Proposal Approved and Forwarded';
            $notifMessage = "Your research proposal \"{$proposal->title}\" has been approved by the Coordinator.";
            AuditLog::create([
                'user_id' => Auth::id(),
                'event' => 'Coordinator Endorsed to URDS',
                'auditable_type' => Research::class,
                'auditable_id' => $proposal->id,
                'old_values' => ['proposal_status_id' => $oldStatus],
                'new_values' => ['proposal_status_id' => 6, 'remarks' => $request->remark],
            ]);
            $admin = User::where('user_role', 'admin')->where('campus_id', $sender->campus_id)->where('active', true)->first();
            if ($admin) {
                Notification::create([
                    'title' => 'Proposal Forwarded for Approval',
                    'content' => "Coordinator forwarded the proposal \"{$proposal->title}\" for final approval.",
                    'datetime' => now(),
                    'sender_id' => $sender->id,
                    'receiver_id' => $admin->id,
                    'link' => route('list.for.approval.proposals', ['view' => 'forApproval']),
                    'link_label' => 'Click here to view',
                ]);
            }
        } elseif ($action === 'revise') {
            $proposal->proposal_status_id = 3;
            $notifTitle = 'Proposal Returned for Revision';
            $notifMessage = "Your research \"{$proposal->title}\" needs revision.";
            AuditLog::create([
                'user_id' => Auth::id(),
                'event' => 'Coordinator Returned for Revision',
                'auditable_type' => Research::class,
                'auditable_id' => $proposal->id,
                'old_values' => ['proposal_status_id' => $oldStatus],
                'new_values' => ['proposal_status_id' => 3, 'remarks' => $request->remark],
            ]);
        } else {
            return back()->withErrors(['Invalid action.']);
        }
        
        $proposal->stop_audit = true;
        $proposal->save();
        if($proposal->proposal_status_id === 3){
            $linkRoute = route('proposal.revisions' , ['view' => 'forRevision']);
        } else {
            $linkRoute = route('proposal.submissions', ['view' => 'allSubmissions']);
        }
        Notification::create([
            'title' => $notifTitle, 
            'content' => $notifMessage, 
            'datetime' => now(), 
            'sender_id' => $sender->id, 
            'receiver_id' => $proposal->users_id,
            'link' => $linkRoute,
            'link_label' => 'Click here to view',
        ]);

        return redirect()->route('list.pending.proposals', ['view' => 'forEvaluation'])
            ->with('success', 'Decision submitted successfully.');
    }

    // URDS Decision
    public function U_submitMarkforProposal(Request $request, $slug)
    {
        $admin = Auth::user();
        if ($admin->user_role !== 'admin') abort(403, 'Unauthorized access.');
        $proposal = Research::where('slug', $slug)->firstOrFail();
        $oldStatus = $proposal->proposal_status_id;
        $request->validate([
            'remark' => 'nullable|string', 
            'required_file1' => 'nullable|file|mimes:pdf|max:20480', 
            'required_file2' => 'nullable|file|mimes:pdf|max:20480'
        ]);

        if ($proposal->proposal_status_id === 6) {
            if ($request->hasFile('required_file1')) 
                $this->handleFileUpload($proposal, $request->file('required_file1'), 'similarity_check');
            if ($request->hasFile('required_file2')) 
                $this->handleFileUpload($proposal, $request->file('required_file2'), 'ai_check');
        }

        $view = '';
        $action = $request->action;

        if ($proposal->proposal_status_id === 6) {
            if ($action === 'approve') {
                $proposal->proposal_status_id = 7; 
                Files::where('research_id', $proposal->id)->update(['verified' => true]);
                $view = 'forApproval';
                AuditLog::create([
                    'user_id' => Auth::id(), 
                    'event' => 'Admin Approved for Colloquium', 
                    'auditable_type' => Research::class, 
                    'auditable_id' => $proposal->id,  
                    'old_values' => ['proposal_status_id' => $oldStatus], 
                    'new_values' => ['proposal_status_id' => 7, 
                    'remarks' => $request->remark]
                ]);
                
                $faculty = User::find($proposal->users_id);
                if ($faculty) Notification::create([
                    'title' => 'Proposal Submitted for Research Colloquium', 
                    'content' => "Your Proposal \"{$proposal->title}\" is now submitted for Colloquium", 
                    'datetime' => now(), 'sender_id' => Auth::id(), 
                    'receiver_id' => $faculty->id,
                    'link' => route('proposal.submissions', ['view' => 'allSubmissions']),
                    'link_label' => 'Click here to view',
                ]);

            } elseif ($action === 'revise') {
                $proposal->proposal_status_id = 5; 
                $view = 'forApproval';
                AuditLog::create([
                    'user_id' => Auth::id(), 
                    'event' => 'Admin Returned for Re-Evaluation', 
                    'auditable_type' => Research::class, 
                    'auditable_id' => $proposal->id,
                    'old_values' => ['proposal_status_id' => $oldStatus], 
                    'new_values' => ['proposal_status_id' => 5, 
                    'remarks' => $request->remark]
                ]);
                
                $coordinator = User::where('user_role', 'coordinator')
                    ->where('campus_id', $proposal->user->campus_id)
                    ->where('college_id', $proposal->user->college_id)
                    ->where('active', true)->first();
                if ($coordinator) Notification::create([
                    'title' => 'Proposal Returned for Re-Evaluation', 
                    'content' => "The proposal \"{$proposal->title}\" has been returned by URDS.", 
                    'datetime' => now(), 'sender_id' => Auth::id(), 
                    'receiver_id' => $coordinator->id, 
                    'link' => route('list.pending.proposals', ['view' => 'forEvaluation']),
                    'link_label' => 'Click to review'
                ]);
            }
        } elseif ($proposal->proposal_status_id === 8) {
             if ($action === 'approve') { 
                $faculty = User::find($proposal->users_id);
                $proposal->proposal_status_id = 11; 
                $proposal->date_started = now(); 
                $view = 'ratedProposal';
                $statusText = 'approved';

                $systemData = SystemManagement::where('campus_id', $admin->campus_id)
                    ->where('active', true)
                    ->whereIn('purpose', ['location','tel_no','fax_no','email','website','date_submission','urds_director','urds_esign','vice_pres_urec','urec_esign','footer_pic','c_index_no','c_transaction_id'])
                    ->get()
                    ->keyBy('purpose');

                $letterData = [
                    'location' => $systemData['location']->content, 
                    'tel_no' => $systemData['tel_no']->content, 
                    'fax_no' => $systemData['fax_no']->content, 
                    'email' => $systemData['email']->content, 
                    'website' => $systemData['website']->content, 
                    'dateToday' => now()->format('F d, Y'), 
                    'dateOfApproval' => now()->format('F d, Y'), 
                    'projectDuration' => $proposal->duration_months,
                    'approvedBudget' => $proposal->budget, 
                    'dateOfSubmission' => $systemData['date_submission']->content, 
                    'directorSign' => storage_path('app/public/' . $systemData['urds_esign']->file_path), 
                    'directorName' => $systemData['urds_director']->content, 
                    'vpSign' => storage_path('app/public/' . $systemData['urec_esign']->file_path), 
                    'vpName' => $systemData['vice_pres_urec']->content, 
                    'footerPic' => storage_path('app/public/' . $systemData['footer_pic']->file_path), 
                    'indexNo' => $systemData['c_index_no']->content . '-' . now()->format('mdY'), 
                    'transactionId' => $systemData['c_transaction_id']->content . '-' . now()->format('mdY-hiA')
                ];

                AuditLog::create([
                    'user_id' => Auth::id(), 
                    'event' => 'Admin Final Approval (Research Started)', 
                    'auditable_type' => Research::class, 
                    'auditable_id' => $proposal->id,
                    'old_values' => ['proposal_status_id' => $oldStatus], 
                    'new_values' => ['proposal_status_id' => 11]
                ]);
                
                Notification::create([
                    'title' => 'Proposal Approved', 
                    'content' => "Congratulations! Your research \"{$proposal->title}\" has been approved.", 
                    'datetime' => now(), 'sender_id' => Auth::id(), 
                    'receiver_id' => $faculty->id, 
                    'link' => route('faculty.list.research', ['filter' => 'ongoing']),
                    'link_label' => 'Click to view'
                ]);

                $coordinator = User::where('user_role', 'coordinator')
                    ->where('campus_id', $proposal->user->campus_id)
                    ->where('college_id', $proposal->user->college_id)
                    ->where('active', true)
                    ->first();
                if ($coordinator) Notification::create([
                    'title' => 'Research Proposal Approved', 
                    'content' => "URDS have forwarded the approved proposal \"{$proposal->title}\" to the faculty.", 
                    'datetime' => now(), 
                    'sender_id' => Auth::id(), 
                    'receiver_id' => $coordinator->id, 
                    'link' => route('coordinator.list.research', ['filter' => 'ongoing']), 
                    'link_label' => 'Click to view'
                ]);

                $average = Ratings::where('research_id', $proposal->id)
                    ->avg('average_rating');
                Mail::to($faculty->email)
                    ->send(new ProposalStatusMail($proposal, $statusText, $average, $letterData));

            } elseif ($action === 'revise') {
                $proposal->proposal_status_id = 9; 
                $view = 'ratedProposal';
                AuditLog::create([
                    'user_id' => Auth::id(), 
                    'event' => 'Admin Returned Rated Proposal', 
                    'auditable_type' => Research::class, 
                    'auditable_id' => $proposal->id,
                    'old_values' => ['proposal_status_id' => $oldStatus], 
                    'new_values' => ['proposal_status_id' => 9, 'remarks' => $request->input('remark')]
                ]);
                $coordinator = User::where('user_role', 'coordinator')
                    ->where('campus_id', $proposal->user->campus_id)
                    ->where('college_id', $proposal->user->college_id)
                    ->where('active', true)
                    ->first();
                if ($coordinator) Notification::create([
                    'title' => 'Research Proposal Reconsidered', 
                    'content' => "URDS returned the rated proposal \"{$proposal->title}\".", 
                    'datetime' => now(), 
                    'sender_id' => Auth::id(), 
                    'receiver_id' => $coordinator->id, 
                    'link' => route('list.returned.proposals', ['view' => 'returnedProposals']),
                    'link_label' => 'Click to review'
                ]);
            }
        }

        $proposal->stop_audit = true;
        $proposal->save();

        if ($request->filled('remark')) Remarks::updateOrCreate(['research_id' => $proposal->id], ['remark' => $request->input('remark')]);

        if($view === 'forApproval') 
            return redirect()->route('list.for.approval.proposals', ['view' => $view])
                ->with('success', 'Decision submitted successfully.');
        elseif($view === 'ratedProposal') 
            return redirect()->route('view.rated.proposals', ['view' => $view])
                ->with('success', 'Rated Proposal Returned Successfully.');
    }

    public function returnToFaculty($slug)
    {
        $proposal = Research::with(['proponents', 'ratings'])
            ->where('slug', $slug)
            ->firstOrFail();
        $faculty = User::find($proposal->users_id); 
        $currentUser = Auth::user();
        if ($proposal->proposal_status_id === 9) 
        {
            $oldStatus = $proposal->proposal_status_id;
            $proposal->proposal_status_id = 10;
            $view = 'returnedProposals';
            AuditLog::create([
                'user_id' => $currentUser->id,
                'event' => ucfirst($currentUser->user_role)." Returned for Revision",
                'auditable_type' => Research::class,
                'auditable_id' => $proposal->id,
                'old_values' => ['proposal_status_id' => $oldStatus],
                'new_values' => ['proposal_status_id' => 3]
            ]);

            Notification::create([
                'title' => 'Proposal Reconsidered',
                'content' => "Your proposal \"{$proposal->title}\" has been rated and returned for reconsideration.",
                'datetime' => now(),
                'sender_id' => Auth::id(),
                'receiver_id' => $faculty->id,
                'link' => route('proposal.revisions' , ['view' => 'forRevision']),
                'link_label' => 'Click here to view your proposal',
            ]);
        } else {
            return redirect()->route('list.returned.proposals')
                ->withErrors(['Invalid proposal status transition.']);
        }
        
        $proposal->stop_audit = true;
        $proposal->save();

        $average = Ratings::where('research_id', $proposal->id)->avg('average_rating');
        Mail::to($faculty->email)
            ->send(new ProposalStatusMail($proposal, 
                'Reconsidered for Revision', $average
            ));

        return redirect()->route('list.returned.proposals', ['view' => $view])
            ->with('success', 'Rated Research Proposal Returned to Faculty Successfully.');
    }

    public function urdsProposalMarkRated($slug)
    {
        $user = Auth::user();
        $proposal = Research::with(['user'])->where('slug', $slug)->firstOrFail();
        if ($user->user_role === 'admin' && ($proposal->user->campus_id !== $user->campus_id || $proposal->proposal_status_id !== 7)) {
            abort(403, 'Unauthorized access.');
        }

        $proposal->proposal_status_id = 8;
        $proposal->save();
        return redirect()->route('urds.view.a.proposal', $proposal->slug)
            ->with('success', 'Proposal mark as rated.');
    }

    protected function handleFileUpload($proposal, $file, $purpose)
    {
        $existingFile = Files::where('research_id', $proposal->id)->where('purpose', $purpose)->first();
        if ($existingFile) {
            if (Storage::disk('public')->exists($existingFile->path)) {
                Storage::disk('public')->delete($existingFile->path);
            }
            $existingFile->delete();
        }

        // FIXED: Generate unique filename
        $fileName = time() . '_' . $purpose . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs($purpose, $fileName, 'public');

        Files::create([
            'research_id' => $proposal->id,
            'file_name' => $fileName,
            'path' => $filePath, 
            'purpose' => $purpose,
            'original_name' => $file->getClientOriginalName()
        ]);
    }
}