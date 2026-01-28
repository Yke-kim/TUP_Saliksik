<?php

namespace App\Http\Controllers\Research;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{
    Auth, 
    Storage
};

use App\Models\{
    Research, 
    Files, 
    Remarks, 
    AuditLog, 
    Notification, 
    SystemManagement, 
    User
};

class ResearchProgressController extends Controller
{
    public function researchUpdateForm($slug)
    {
        $user = Auth::user();
        
        $research = Research::with(['proponents', 'thematic_area'])
            ->where('slug', $slug)
            ->firstOrFail();

        if($user->id !== $research->users_id) abort(403, 'Unauthorized access.');

        $submissionNote = SystemManagement::where('campus_id', $user->campus_id)
            ->where('purpose', 'submission_note')
            ->where('active', true)
            ->first();

        return view('logged-pages.research-page.research-update', compact('research', 'submissionNote'));
    }

    public function updateResearch(Request $request, $slug)
    {
        $user = Auth::user();
        if ($user->user_role !== 'faculty') abort(403, 'Unauthorized access.');
        
        $research = Research::where('slug', $slug)->firstOrFail();
        
        Remarks::where('research_id', $research->id)->delete();
        $files = Files::where('research_id', $research->id)->where('verified', false)->get();
        foreach ($files as $file) {
            Storage::disk('public')->delete($file->path);
            $file->delete();
        }

        $section = $request->input('section');
        $successMessage = '';

        switch ($section) {
            case 'ppmp.pr':
                if (!$request->hasFile('ppmp_file') && !$request->hasFile('pr_file')) 
                    return back()->with('error', 'Please upload at least one file.');
                if ($request->hasFile('ppmp_file')) 
                    $this->storeFile($research, $request->file('ppmp_file'), 'project_procurement_management_plan');
                if ($request->hasFile('pr_file')) 
                    $this->storeFile($research, $request->file('pr_file'), 'purchase_request');
                $research->proposal_status_id = 13; 
                $successMessage = 'PPMP or PR file(s) successfully uploaded.';
                break;
            case 'progress.report':
                $request->validate(['progress_file' => 'required|mimes:pdf|max:20480']);
                $this->storeFile($research, $request->file('progress_file'), 'progress_report');
                $research->proposal_status_id = 13; 
                $successMessage = 'Research Progress Report successfully uploaded.';
                break;
            case 'terminal.report':
                $request->validate(['terminal_file' => 'required|mimes:pdf|max:20480']);
                $this->storeFile($research, $request->file('terminal_file'), 'terminal_report');
                $research->proposal_status_id = 13; 
                $successMessage = 'Research Terminal Report successfully submitted.';
                break;
            default: return back()->with('error', 'Invalid update section.');
        }
        $research->save(); 
        
        $coordinator = User::where('user_role', 'coordinator')
            ->where('campus_id', $research->user->campus_id)
            ->where('college_id', $research->user->college_id)
            ->where('active', true)
            ->first();

        if ($coordinator) {
            Notification::create([
                'title' => 'Update for Evaluation',
                'content' => "An update for the ongoing research '{$research->title}' has been submitted.",
                'datetime' => now(),
                'sender_id' => Auth::id(),
                'receiver_id' => $coordinator->id,
                'link' => route('coordinator.list.research', ['filter' => 'ongoing-update']), 
                'link_label' => 'Click here to review',
            ]);
        }

        $eventType = match($section) { 
            'ppmp.pr' => 'Uploaded PPMP/PR', 
            'progress.report' => 'Uploaded Progress Report', 
            'terminal.report' => 'Uploaded Terminal Report', 
            default => 'Updated Research Files' 
        };
        
        AuditLog::create([
            'user_id' => Auth::id(), 
            'event' => $eventType, 
            'auditable_type' => Research::class, 
            'auditable_id' => $research->id,
        ]);

        return redirect()->route('faculty.view.research', $research->slug)
            ->with('success', $successMessage);
    }

    public function researchUpdateFileDelete($researchSlug, $fileSlug)
    {
        $user = Auth::user();
        
        $research = Research::where('slug', $researchSlug)->firstOrFail();

        $file = Files::where('slug', $fileSlug)->firstOrFail();

        if ($user->user_role !== 'faculty' || $research->users_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        if ($file->research_id !== $research->id) {
            abort(403, 'Mismatch.');
        }

        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }
        
        $file->delete();

        return redirect()->route('faculty.view.research', $research->slug)
            ->with('success', 'File successfully deleted.');
    }

    public function submitResearchUpdateVerification(Request $request, $slug)
    {
        $user = Auth::user();
        if ($user->user_role === 'faculty') abort(403, 'Unauthorized access.');
        $research = Research::where('slug', $slug)->firstOrFail();

        if (!in_array($research->proposal_status_id, [13, 14])) 
            return redirect()->back()
            ->with('error', 'Not eligible for verification.');
        
        // Coordinator Verification
        if($user->user_role === 'coordinator' && $research->proposal_status_id === 13){
            $action = $request->action;
            if ($request->filled('remark')) Remarks::updateOrCreate(
                ['research_id' => $research->id], 
                ['remark' => $request->remark]
            );

            if ($action === 'approve') {
                $research->proposal_status_id = 14; 
                AuditLog::create([
                    'user_id' => Auth::id(), 
                    'event' => 'Coordinator Endorsed Update', 
                    'auditable_type' => Research::class, 
                    'auditable_id' => $research->id,
                ]);
                $adminUsers = User::where('user_role', 'admin')
                    ->where('campus_id', $user->campus_id)
                    ->where('active', true)
                    ->get();
                foreach ($adminUsers as $admin) {
                    Notification::create([
                        'title' => 'Update for Approval', 
                        'content' => "Update for '{$research->title}' submitted for approval.", 
                        'datetime' => now(), 
                        'sender_id' => Auth::id(), 
                        'receiver_id' => $admin->id, 
                        'link' => route('urds.list.research', ['filter' => 'ongoing-update']),
                        'link_label' => 'Click to review']);
                }
            } elseif ($action === 'revise') {
                $research->proposal_status_id = 12; 
                AuditLog::create([
                    'user_id' => Auth::id(), 
                    'event' => 'Coordinator Returned Update', 
                    'auditable_type' => Research::class, 
                    'auditable_id' => $research->id,
                ]);
                Notification::create([
                    'title' => 'Update Returned for Revision', 
                    'content' => "Update for '{$research->title}' returned for revision.", 
                    'datetime' => now(), 'sender_id' => Auth::id(), 
                    'receiver_id' => $research->users_id, 
                    'link' => route('faculty.list.research', ['filter' => 'ongoing-update']), 
                    'link_label' => 'View remarks'
                ]);
            }
            $research->save();
            return redirect()->route('coordinator.list.research')
                ->with('success', 'Decision submitted successfully.');
        }

        // Admin Verification
        if($user->user_role === 'admin' && $research->proposal_status_id === 14){
            $action = $request->action;
            if ($request->filled('remark')) Remarks::updateOrCreate(
                ['research_id' => $research->id], 
                ['remark' => $request->remark]
            );

            if ($action === 'approve') {
                $research->proposal_status_id = 11; 
                $files = Files::where('research_id', $research->id)
                    ->where('verified', false)
                    ->get();
                foreach ($files as $file) {
                    if($file->purpose === 'terminal_report'){
                        $research->proposal_status_id = 15; 
                        $research->date_completed = now();
                    }
                    $file->verified = true;
                    $file->save();
                }
                $event = ($research->proposal_status_id === 15) ? 'Admin Marked Research as Completed' : 'Admin Verified Update';
                AuditLog::create([
                    'user_id' => Auth::id(), 
                    'event' => $event, 'auditable_type' => Research::class, 
                    'auditable_id' => $research->id,
                ]);
                
                $msg = ($research->proposal_status_id === 15) 
                    ? "Congratulations! '{$research->title}' marked as completed." : "Update for '{$research->title}' approved.";
                Notification::create([
                    'title' => ($research->proposal_status_id === 15) ? 'Research Completed' : 'Update Approved', 
                    'content' => $msg, 
                    'datetime' => now(), 
                    'sender_id' => Auth::id(), 
                    'receiver_id' => $research->users_id, 
                    'link' => route('faculty.view.research', $research->slug), 
                    'link_label' => 'View']);

            } elseif ($action === 'revise') {
                $research->proposal_status_id = 13; 
                AuditLog::create([
                    'user_id' => Auth::id(), 
                    'event' => 'Admin Returned Update', 
                    'auditable_type' => Research::class, 
                    'auditable_id' => $research->id,
                ]);
                $coordinator = User::where('user_role', 'coordinator')
                    ->where('campus_id', $research->user->campus_id)
                    ->where('college_id', $research->user->college_id)
                    ->where('active', true)
                    ->first();
                if ($coordinator) 
                    Notification::create([
                        'title' => 'Update Returned for Re-Evaluation', 
                        'content' => "Update for '{$research->title}' returned by URDS.", 
                        'datetime' => now(), 
                        'sender_id' => Auth::id(), 
                        'receiver_id' => $coordinator->id, 
                        'link' => route('coordinator.list.research', ['filter' => 'ongoing-update']), 
                        'link_label' => 'Review']);
            }
            $research->save();
            return redirect()->route('urds.list.research')
                ->with('success', 'Decision submitted successfully.');
        }

        if ($request->filled('remark')) 
            Remarks::updateOrCreate(
                ['research_id' => $research->id], 
                ['remark' => $request->remark]
            );
    }

    private function storeFile($research, $file, $purpose) {
        $fileName = time() . '_' . $purpose . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($purpose, $fileName, 'public');
        
        Files::create([
            'research_id' => $research->id, 
            'purpose' => $purpose, 
            'original_name' => $file->getClientOriginalName(), 
            'path' => $path
        ]);
    }
}