<?php

namespace App\Http\Controllers\Research;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\{
    Auth, 
    Storage
};

use App\Models\{
    Research, 
    CallForProposals, 
    Files, 
    ResearchProponent, 
    User, 
    ResearcherCategories, 
    ThematicArea, 
    SystemManagement, 
    AuditLog, 
    Notification, 
    Remarks
};

class ProposalSubmissionController extends Controller
{
    public function storeProposal(Request $request, $slug = null)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in.');
        }
        
        // Logic to find the ID of the reconsidered proposal if a slug exists
        $oldResearchId = null;
        if ($slug) {
            $oldProposal = Research::where('slug', $slug)
                ->where('users_id', $user->id)
                ->first();
            
            if ($oldProposal) {
                $oldResearchId = $oldProposal->id;
            }
        }

        $isDraft = $request->input('action') === 'draft';
        $callForProposal = CallForProposals::where('campus_id', $user->campus_id)->first();
        
        if ($callForProposal) {
            $currentDate = now();
            if (!$isDraft && ($currentDate->lt($callForProposal->start_date) || $currentDate->gt($callForProposal->deadline))) {
                return redirect()->route('proposal-tab')->with('error', 'Call for Proposals is closed.');
            }
        }

        $rules = [
            'title' => 'required|string|max:255',
            'research_proponents' => 'array|nullable',
            'research_proponents.*' => $isDraft ? 'nullable|string|max:255' : 'required|string|max:255',
            'researcher_category_ids' => 'array|nullable',
            'researcher_category_ids.*' => 'required_with:research_proponents.*|nullable|exists:researcher_categories,id',
            'researcher_sex' => 'array|nullable',
            'researcher_sex.*' => 'required_with:research_proponents.*|nullable|in:Male,Female',
            'thematic_area_id' => $isDraft ? 'nullable|exists:thematic_area,id' : 'required|exists:thematic_area,id',
            'description' => $isDraft ? 'nullable|string' : 'required|string',
            'budget' => $isDraft ? 'nullable|decimal:0,2|max:999999999999.99' : 'required|decimal:0,2|max:999999999999.99',
            'duration_months' => $isDraft ? 'nullable|integer|max:99' : 'required|integer|max:99',
            'file1' => $isDraft ? 'nullable|file|mimes:pdf|max:20480' : 'required|file|mimes:pdf|max:20480',
            'file1b' => $isDraft ? 'nullable|file|mimes:doc,docx|max:20480' : 'required|file|mimes:doc,docx|max:20480',
            'file2' => $isDraft ? 'nullable|file|mimes:pdf|max:20480' : 'required|file|mimes:pdf|max:20480',
            'file3' => $isDraft ? 'nullable|file|mimes:pdf|max:20480' : 'required|file|mimes:pdf|max:20480',
        ];

        $validatedData = $request->validate($rules);

        $leaderCount = collect($request->input('researcher_category_ids', []))
            ->filter(fn($id) => $id == 1)
            ->count();
        if ($leaderCount > 1) {
            return back()
                ->withErrors(['Only one "Project Leader" is allowed per proposal.'])
                ->withInput();
        }

        $research = Research::create([
            'users_id' => $user->id,
            'old_research_id' => $oldResearchId,
            'title' => $validatedData['title'] ?? null,
            'description' => $validatedData['description'] ?? null,
            'thematic_area_id' => $validatedData['thematic_area_id'] ?? null,
            'proposal_status_id' => $isDraft ? 2 : 4,
            'date_submitted' => $isDraft ? null : now(),
            'budget' => $validatedData['budget'] ?? null,
            'duration_months' => $validatedData['duration_months'] ?? null,
        ]);

        $fileMapping = [
            'file1' => ['folder' => 'research_proposal', 'purpose' => 'research_proposal'],
            'file1b' => ['folder' => 'research_proposal_word', 'purpose' => 'research_proposal_word'],
            'file2' => ['folder' => 'project_procurement_management_plan', 'purpose' => 'project_procurement_management_plan'],
            'file3' => ['folder' => 'purchase_request', 'purpose' => 'purchase_request'],
        ];

        foreach ($fileMapping as $key => $info) {
            if ($request->hasFile($key)) {
                $uploadedFile = $request->file($key);
                
                // Fixed: Generate unique filename
                $fileName = time() . '_' . $info['purpose'] . '.' . $uploadedFile->getClientOriginalExtension();
                $filePath = $uploadedFile->storeAs($info['folder'], $fileName, 'public');
                
                Files::create([
                    'research_id' => $research->id,
                    'purpose' => $info['purpose'],
                    'original_name' => $uploadedFile->getClientOriginalName(),
                    'path' => $filePath,
                ]);
            }
        }

        $proponents = $validatedData['research_proponents'] ?? [];
        $categories = $validatedData['researcher_category_ids'] ?? [];
        $sexes = $validatedData['researcher_sex'] ?? [];

        if (count($proponents) !== count($categories) || count($proponents) !== count($sexes)) {
            return back()->withErrors(['Mismatch between proponents, categories, and sex values.'])->withInput();
        }

        foreach (array_map(null, $proponents, $categories, $sexes) as [$proponentName, $categoryId, $sex]) {
            $userProponent = User::whereRaw("TRIM(CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name)) = ?", [trim($proponentName)])->first();
            ResearchProponent::create([
                'research_id' => $research->id,
                'users_id' => $userProponent?->id,
                'name' => $proponentName,
                'researcher_category_id' => $categoryId,
                'sex' => $userProponent?->sex ?? $sex,
            ]);
        }
        
        $this->notifyOnSubmission($user, $research, $isDraft);

        AuditLog::create([
            'user_id' => $user->id,
            'event' => $isDraft ? 'Draft Created' : 'New Proposal Submitted',
            'auditable_type' => Research::class,
            'auditable_id' => $research->id,
            'user_agent' => $request->userAgent(),
            'new_values' => ['title' => $research->title, 'cost' => $research->budget],
        ]);

        return redirect()->route('proposal-tab')
            ->with('success', $isDraft ? 'Proposal saved as draft!' : 'Proposal submitted successfully!');
    }

    public function editDraft($slug)
    {
        $user = Auth::user();
        
        $proposal = Research::with(['proponents', 'thematic_area'])
            ->where('slug', $slug)
            ->firstOrFail();

        if ($user->id !== $proposal->users_id) {
            abort(403, 'Unauthorized access.');
        }

        $facultyUsers = User::where('user_role', 'faculty')
            ->where('campus_id', $user->campus_id)
            ->get();

        $callForProposal = CallForProposals::where('campus_id', $user->campus_id)->first();
        if ($callForProposal) {
            $currentDate = now();
            $callForProposalStatus = ($currentDate->lt($callForProposal->start_date) || $currentDate->gt($callForProposal->deadline)) ? 'closed' : 'open';
        } else {
            $callForProposalStatus = 'open'; 
        }

        $categories = ResearcherCategories::select('id', 'category')
            ->where('active', true)
            ->orderBy('id')
            ->get();

        $projectLeaderCategory = $categories
            ->where('category', 'Project Leader')
            ->first();
        $associateCategory = $categories    
            ->where('category', 'Associate Researcher')
            ->first();
        
        $projectLeaderCategoryId = $projectLeaderCategory->id ?? null;
        $associateCategoryId = $associateCategory->id ?? null;

        $thematicAreas = ThematicArea::select('id','area')
            ->where('campus_id', $user->campus_id)
            ->where('active', true)
            ->orderBy('id')
            ->get();

        $submissionNote = SystemManagement::where('campus_id', $user->campus_id)
            ->where('purpose', 'submission_note')
            ->where('active', true)
            ->first();

        return view('logged-pages.proposal-pages.submit-proposal', 
            compact(
                'proposal', 
                'callForProposalStatus', 
                'facultyUsers', 
                'categories', 
                'thematicAreas', 
                'submissionNote', 
                'projectLeaderCategoryId', 
                'associateCategoryId')
            );
    }

    public function update(Request $request, $slug)
    {
        $proposal = Research::where('slug', $slug)->firstOrFail();
        Remarks::where('research_id', $proposal->id)->delete();
        if (Auth::user()->id !== $proposal->users_id) {
            abort(403, 'Unauthorized access.');
        }
        $isDraft = $request->input('action') === 'draft';

        $rules = [
            'title' => 'required|string|max:255',
            'research_proponents' => 'array|nullable',
            'research_proponents.*' => $isDraft ? 'nullable|string|max:255' : 'required|string|max:255',
            'researcher_category_ids' => 'array|nullable',
            'researcher_category_ids.*' => 'required_with:research_proponents.*|nullable|exists:researcher_categories,id',
            'researcher_sex' => 'array|nullable',
            'researcher_sex.*' => 'required_with:research_proponents.*|nullable|in:Male,Female',
            'thematic_area_id' => $isDraft ? 'nullable|exists:thematic_area,id' : 'required|exists:thematic_area,id',
            'description' => $isDraft ? 'nullable|string' : 'required|string',
            'budget' => $isDraft ? 'nullable|decimal:0,2|max:999999999999.99' : 'required|decimal:0,2|max:999999999999.99',
            'duration_months' => $isDraft ? 'nullable|integer|max:99' : 'required|integer|max:99',
        ];
        $request->validate($rules);
        $user = Auth::user();

        $callForProposal = CallForProposals::where('campus_id', $user->campus_id)->first();
        if ($callForProposal) {
            $currentDate = now();
            if (!$isDraft && ($currentDate->lt($callForProposal->start_date) || $currentDate->gt($callForProposal->deadline))) {
                return redirect()->route('proposal-tab')->with('error', 'Call for Proposals is closed.');
            }
        }  
        
        $originalStatus = $proposal->proposal_status_id;
        $filePurposes = [
            'file1' => 'research_proposal', 
            'file1b' => 'research_proposal_word', 
            'file2' => 'project_procurement_management_plan', 
            'file3' => 'purchase_request'
        ];

        foreach ($filePurposes as $inputName => $purpose) {
            if ($request->hasFile($inputName)) {
                $oldFile = $proposal->files()
                    ->where('purpose', $purpose)
                    ->first();
                if ($oldFile) {
                    Storage::disk('public')
                        ->delete($oldFile->path);
                    $oldFile->delete();
                }
                $uploadedFile = $request->file($inputName);
                
                // Fixed: Generate unique filename
                $fileName = time() . '_' . $purpose . '.' . $uploadedFile->getClientOriginalExtension();
                $filePath = $uploadedFile->storeAs($purpose, $fileName, 'public');

                Files::create([
                    'research_id' => $proposal->id,
                    'purpose' => $purpose,
                    'original_name' => $uploadedFile->getClientOriginalName(),
                    'path' => $filePath,
                ]);
            }
        }

        $leaderCount = collect($request->researcher_category_ids)
            ->filter(fn($id) => $id == 1)
            ->count();
        if ($leaderCount > 1) return back()
            ->withErrors(['You can only assign one Project Leader.'])
            ->withInput();

        $proposal->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'thematic_area_id' => $request->input('thematic_area_id'),
            'proposal_status_id' => $isDraft ? 2 : 4,
            'budget' => $request->input('budget'),
            'duration_months' => $request->input('duration_months'),
            'date_submitted' => $isDraft ? null : now(),
        ]);

        $proposal->proponents()->delete();
        $proponents = $request->input('research_proponents', []);
        $categories = $request->input('researcher_category_ids', []);
        $sexes = $request->input('researcher_sex', []);

        if (count($proponents) !== count($categories) || count($proponents) !== count($sexes)) 
            return back()->withErrors(['Mismatch data.'])
            ->withInput();

        foreach (array_map(null, $proponents, $categories, $sexes) as [$name, $categoryId, $sex]) {
            $userProponent = User::whereRaw("TRIM(CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name)) = ?", [trim($name)])->first();
            $proposal->proponents()->create([
                'users_id' => $userProponent?->id,
                'name' => $name,
                'researcher_category_id' => $categoryId,
                'sex' => $userProponent?->sex ?? $sex, 
            ]);
        }

        // Clean up check files
        $proposal->files()->whereIn('purpose', ['ai_check', 'similarity_check'])->each(function($file) {
            Storage::disk('public')
                ->delete($file->path);
            $file->delete();
        });

        if (!$isDraft) {
            $isRevision = $originalStatus === 3;
            $title = $isRevision ? 'Proposal Resubmitted (After Revision)' : 'New Proposal Submitted';
            $content = $isRevision ? "Your revised research \"{$proposal->title}\" has been resubmitted." : "Your research \"{$proposal->title}\" has been submitted.";

            $coordinator = User::where('user_role', 'coordinator')
                ->where('college_id', $user->college_id)
                ->where('active', true)
                ->first();
            if ($coordinator) {
                Notification::create([
                    'title' => $title,
                    'content' => $isRevision ? "{$user->first_name} has resubmitted a revised proposal." : "{$user->first_name} submitted a new proposal.",
                    'datetime' => now(),
                    'sender_id' => $user->id,
                    'receiver_id' => $coordinator->id,
                    'link' => route('list.pending.proposals', ['view' => 'forEvaluation']),
                    'link_label' => 'Click to review',
                ]);
            }
            Notification::create([
                'title' => $title,
                'content' => $content,
                'datetime' => now(),
                'sender_id' => $user->id,
                'receiver_id' => $user->id,
            ]);
        }
        
        AuditLog::create([
            'user_id' => $user->id,
            'event' => $isDraft ? 'Draft Created' : 'New Proposal Submitted',
            'auditable_type' => Research::class,
            'auditable_id' => $proposal->id,
            'user_agent' => $request->userAgent(),
            'new_values' => ['title' => $proposal->title, 'cost' => $proposal->budget],
        ]);

        return redirect()->route('proposal-tab')
            ->with('success', $isDraft ? 'Draft updated successfully.' : 'Proposal updated and submitted successfully.');
    }

    public function deleteDraft($slug)
    {
        $user = Auth::user();

        $proposal = Research::where('slug', $slug)->firstOrFail();

        if ($proposal->proposal_status_id !== 2) {
            return redirect()->route('proposal-tab')->with('error', 'Only drafts can be deleted.');
        }

        if ($user->id !== $proposal->users_id) {
            abort(403, 'Unauthorized access.');
        }

        $proposal->delete();

        return redirect()->route('list.of.drafts', ['view' => 'drafts'])
            ->with('success', 'Draft proposal deleted successfully!');
    }

    private function notifyOnSubmission(User $user, Research $research, bool $isDraft)
    {
        $coordinator = User::where('user_role', 'coordinator')
            ->where('college_id', $user->college_id)
            ->where('active', true)
            ->first();
        if (!$isDraft && $coordinator) {
            Notification::create([
                'title' => 'New Proposal Submitted',
                'content' => "{$user->first_name} submitted a new proposal titled \"{$research->title}\".",
                'datetime' => now(),
                'sender_id' => $user->id,
                'receiver_id' => $coordinator->id,
                'link' => route('list.pending.proposals', ['view' => 'forEvaluation']),
                'link_label' => 'Click to review',
            ]);
        }
        Notification::create([
            'title' => $isDraft ? 'Proposal Saved as Draft' : 'Proposal Submitted',
            'content' => $isDraft ? "Your draft \"{$research->title}\" has been saved." : "Your proposal \"{$research->title}\" was submitted for evaluation.",
            'datetime' => now(),
            'sender_id' => $user->id,
            'receiver_id' => $user->id,
        ]);
    }
}