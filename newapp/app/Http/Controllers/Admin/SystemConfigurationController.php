<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\{
    Auth, 
    Storage
};

use App\Models\{
    SystemManagement, 
    Colleges, 
    Criterias, 
    Interpretations, 
    RatingLegend, 
    AuditLog, 
    ThematicArea,
    CallForProposals,
    AnnouncementImages,
    User,
    Notification,
    Research,
    Campuses
};

use function Symfony\Component\Clock\now;

class SystemConfigurationController extends Controller
{
    public function managementPolicy()
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        
        $defaultPurposes = collect([
            'submission_note', 'evaluation_note', 'drp_template', 'ppmp_template', 'pr_template',
            'research_contract_template', 'progress_report_template', 'terminal_report_template',
            'location', 'tel_no', 'fax_no', 'email', 'website', 'index_no', 'issue_no', 'direction',
            'chairman_of_judges', 'urds_director', 'date_submission', 'urds_esign', 'vice_pres_urec',
            'urec_esign', 'footer_pic', 'c_index_no', 'c_transaction_id',
        ])->diff(['panelistlog_background'])->all();

        $defaultQuery = SystemManagement::where('active', true)
            ->where('campus_id', $user->campus_id)
            ->whereIn('purpose', $defaultPurposes);

        $specificQuery = SystemManagement::where('active', true)
            ->where('campus_id', 1)
            ->where('purpose', 'panelistlog_background');

        $systemData = $defaultQuery->union($specificQuery)
            ->get()
            ->keyBy('purpose');
    
        $colleges = Colleges::where('campus_id', $user->campus_id)->orderBy('id', 'asc')->get();
        $criteria = Criterias::where('campus_id', $user->campus_id)->orderBy('id', 'asc')->get();
        $interpretations = Interpretations::where('campus_id', $user->campus_id)->orderBy('id', 'asc')->get();
        $ratingLegend = RatingLegend::where('campus_id', $user->campus_id)->orderBy('id', 'asc')->get();

        return view('logged-pages.urds-pages.management-policy', compact('systemData', 'colleges', 'criteria', 'interpretations', 'ratingLegend'));
    }

    public function updateSystemSetting(Request $request)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        $section = $request->input('section');
        $campusId = $user->campus_id;

        // --- VALIDATIONS ---
        switch ($section) {
            case 'submission_note':
                $request->validate(['submission_note' => 'required|string|max:5000']);
                break;
            
            case 'evaluation_note':
                $request->validate(['evaluation_note' => 'required|string|max:5000']);
                break;

            case 'file_templates':
                $request->validate([
                    'drp_template'                 => 'nullable|mimes:doc,docx',
                    'ppmp_template'                => 'nullable|mimes:xlsx',
                    'pr_template'                  => 'nullable|mimes:xlsx',
                    'research_contract_template'   => 'nullable|mimes:doc,docx',
                    'progress_report_template'     => 'nullable|mimes:doc,docx',
                    'terminal_report_template'     => 'nullable|mimes:doc,docx',
                ]);
                break;

            case 'research_form-mp':
                $request->validate([
                    'location' => 'required|string|max:255', 'tel_no' => 'required|string|max:255',
                    'fax_no' => 'required|string|max:255', 'email' => 'required|email|max:255',
                    'website' => 'required|string|max:255', 'index_no' => 'required|string|max:255',
                    'issue_no' => 'required|string|max:255', 'direction' => 'required|string',
                    'chairman_of_judges' => 'required|string|max:255', 'urds_director' => 'required|string|max:255',
                ]);
                break;

            case 'research_form-edit':
                $request->validate([
                    'location' => 'required|string|max:255', 'tel_no' => 'required|string|max:255',
                    'fax_no' => 'required|string|max:255', 'email' => 'required|email|max:255',
                    'website' => 'required|string|max:255', 'index_no' => 'required|string|max:255',
                    'issue_no' => 'required|string|max:255', 'direction' => 'required|string',
                    'chairman_of_judges' => 'required|string|max:255', 'urds_director' => 'required|string|max:255',
                ]);
                break;

            case 'congratulatory_form-mp':
                $request->validate([
                    'location' => 'required|string|max:255', 'tel_no' => 'required|string|max:255',
                    'fax_no' => 'required|string|max:255', 'email' => 'required|email|max:255',
                    'website' => 'required|string|max:255', 'date_submission' => 'required|string|max:255',
                    'c_index_no' => 'required|string|max:255', 'c_transaction_id' => 'required|string|max:255',
                    'vice_pres_urec' => 'required|string|max:255', 'urds_director' => 'required|string|max:255',
                    'urds_esign' => 'nullable|mimes:png,jpg,jpeg|max:20480', 'urec_esign' => 'nullable|mimes:png,jpg,jpeg|max:20480',
                    'footer_pic' => 'nullable|mimes:png,jpg,jpeg|max:20480',
                ]);
                break;

            case 'thematic_area':
                $request->validate(['area' => 'required|string|max:255']);
                break;

            case 'colleges':
                $request->validate(['college_name' => 'required|string|max:255']);
                break;

            case 'criteria':
                $request->validate(['criteria' => 'required|string|max:255']);
                break;

            case 'interpretations':
                $request->validate(['start_range' => 'required|decimal:0,2', 'end_range' => 'required|decimal:0,2', 'final_interpretation' => 'required|string|max:255']);
                break;

            case 'rating_legend':
                $request->validate(['score' => 'required|integer|min:0', 'description'  => 'required|string|max:255']);
                break;

            case 'panelistlog_background':
                $request->validate(['panelist_background' => 'required|mimes:jpg,jpeg,png|max:20480']);
                break;

            default:
                return back()->with('error', 'Invalid section selected.');
        }

        // --- EXECUTION & AUDIT LOGGING ---
        switch ($section) {
            case 'submission_note':
                SystemManagement::updateOrCreate(
                    ['campus_id' => $campusId, 'purpose' => 'submission_note'],
                    ['content' => $request->submission_note, 'active' => true]
                );
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Updated Submission Note',
                    'auditable_type' => SystemManagement::class,
                    'auditable_id' => 0, 
                    'user_agent' => $request->userAgent(),
                ]);
                break;
            
            case 'evaluation_note':
                SystemManagement::updateOrCreate(
                    ['campus_id' => $campusId, 'purpose' => 'evaluation_note'],
                    ['content' => $request->evaluation_note, 'active' => true]
                );
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Updated Evaluation Note',
                    'auditable_type' => SystemManagement::class,
                    'auditable_id' => 0, 
                    'user_agent' => $request->userAgent(),
                ]);
                break;
            
            case 'file_templates':
                $updatedFiles = [];
                foreach (['drp_template', 'ppmp_template', 'pr_template', 'research_contract_template', 'progress_report_template', 'terminal_report_template'] as $fileKey) {
                if ($request->hasFile($fileKey)) {
                    
                    $systemManagement = SystemManagement::where('campus_id', $campusId)
                                                        ->where('purpose', $fileKey)
                                                        ->first();

                    if ($systemManagement && $systemManagement->file_path) {
                        Storage::disk('public')->delete($systemManagement->file_path);
                    }
                    
                    $extension = $request->file($fileKey)->getClientOriginalExtension();
                    $originalName = time() . '_' . $fileKey . '.' . $extension;
                    
                    $filePath = $request->file($fileKey)->storeAs('templates', $originalName, 'public');

                    SystemManagement::updateOrCreate(
                        ['campus_id' => $campusId, 'purpose' => $fileKey],
                        ['file_path' => $filePath, 'active' => true]
                    );
                    $updatedFiles[] = $fileKey;
                }
                }
                if (!empty($updatedFiles)) {
                    AuditLog::create([
                        'user_id' => $user->id,
                        'event' => 'Admin Updated File Templates',
                        'auditable_type' => SystemManagement::class,
                        'auditable_id' => 0,
                        'user_agent' => $request->userAgent(),
                        'new_values' => ['files_updated' => $updatedFiles],
                    ]);
                }
                break;

            case 'research_form-mp':
                $fields = [
                    'location', 'tel_no', 'fax_no', 'email', 'website',
                    'index_no', 'issue_no', 'direction',
                    'chairman_of_judges', 'urds_director'
                ];

                foreach ($fields as $field) {
                    SystemManagement::updateOrCreate(
                        ['campus_id' => $campusId, 'purpose' => $field],
                        ['content' => $request->$field, 'active' => true]
                    );
                }
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Updated Colloquium Form Settings',
                    'auditable_type' => SystemManagement::class,
                    'auditable_id' => 0,
                    'user_agent' => $request->userAgent(),
                ]);
                break;

            case 'research_form-edit':
                $fields = [
                    'location', 'tel_no', 'fax_no', 'email', 'website',
                    'index_no', 'issue_no', 'direction',
                    'chairman_of_judges', 'urds_director'
                ];

                foreach ($fields as $field) {
                    SystemManagement::updateOrCreate(
                        ['campus_id' => $campusId, 'purpose' => $field],
                        ['content' => $request->$field, 'active' => true]
                    );
                }
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Updated Colloquium Form Settings',
                    'auditable_type' => SystemManagement::class,
                    'auditable_id' => 0,
                    'user_agent' => $request->userAgent(),
                ]);
                return redirect()->route('panelist.with.ratings')
                    ->with('success', ucfirst(str_replace('_', ' ', $section)) . ' updated successfully!')
                    ->with('active_section', $section); 
                break;

             case 'congratulatory_form-mp':
                $fields = [
                    'location', 'tel_no', 'fax_no', 'email', 'website',
                    'date_submission', 'c_index_no', 'c_transaction_id',
                    'vice_pres_urec', 'urds_director'
                ];

                foreach ($fields as $field) {
                    SystemManagement::updateOrCreate(
                        ['campus_id' => $campusId, 'purpose' => $field],
                        ['content' => $request->$field, 'active' => true]
                    );
                }
                
                foreach (['urds_esign', 'urec_esign', 'footer_pic'] as $fileKey) {
                    if ($request->hasFile($fileKey)) {
                        
                        $systemManagement = SystemManagement::where('campus_id', $campusId)
                                                            ->where('purpose', $fileKey)
                                                            ->first();

                        if ($systemManagement && $systemManagement->file_path) {
                            Storage::disk('public')->delete($systemManagement->file_path);
                        }
                        
                        $extension = $request->file($fileKey)->getClientOriginalExtension();
                        $originalName = time() . '_' . $fileKey . '.' . $extension;
                        $filePath = $request->file($fileKey)->storeAs('esign', $originalName, 'public');

                        SystemManagement::updateOrCreate(
                            ['campus_id' => $campusId, 'purpose' => $fileKey],
                            ['file_path' => $filePath, 'active' => true]
                        );
                    }
                }

                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Updated Colloquium Form Settings',
                    'auditable_type' => SystemManagement::class,
                    'auditable_id' => 0,
                    'user_agent' => $request->userAgent(),
                ]);
                break;

            case 'thematic_area':
                $area = ThematicArea::create([
                    'campus_id' => $campusId,
                    'area' => $request->area,
                    'active' => true,
                ]);
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Created Thematic Area',
                    'auditable_type' => ThematicArea::class,
                    'auditable_id' => $area->id,
                    'user_agent' => $request->userAgent(),
                    'new_values' => ['area' => $request->area],
                ]);
                return redirect()->route('update.thematic.area')
                ->with('success', ucfirst(str_replace('_', ' ', $section)) . ' updated successfully!');
                break;

            case 'colleges':
                $college = Colleges::create([
                    'campus_id' => $campusId,
                    'college_name' => $request->college_name,
                    'active' => true,
                ]);
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Created College',
                    'auditable_type' => Colleges::class,
                    'auditable_id' => $college->id,
                    'user_agent' => $request->userAgent(),
                    'new_values' => ['name' => $request->college_name],
                ]);
                break;

            case 'criteria':
                $criteria = Criterias::create([
                    'campus_id' => $campusId,
                    'criteria' => $request->criteria,
                    'active' => true,
                ]);
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Created Evaluation Criteria',
                    'auditable_type' => Criterias::class,
                    'auditable_id' => $criteria->id,
                    'user_agent' => $request->userAgent(),
                    'new_values' => ['campus_id' => $campusId, 'criteria' => $request->criteria],
                ]);
                break;

            case 'interpretations':
                $interpretation = Interpretations::create([
                    'campus_id' => $campusId,
                    'start_range' => $request->start_range,
                    'end_range' => $request->end_range,
                    'final_interpretation' => $request->final_interpretation,
                    'active' => true,
                ]);
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Created Interpretation Range',
                    'auditable_type' => Interpretations::class,
                    'auditable_id' => $interpretation->id,
                    'user_agent' => $request->userAgent(),
                    'new_values' => ['campus_id' => $campusId, 'interpretation' => $request->final_interpretation],
                ]);
                break;

            case 'rating_legend':
                $legend = RatingLegend::create([
                    'campus_id' => $campusId,
                    'score' => $request->score,
                    'description' => $request->description,
                    'active' => true,
                ]);
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Created Rating Legend',
                    'auditable_type' => RatingLegend::class,
                    'auditable_id' => $legend->id,
                    'user_agent' => $request->userAgent(),
                    'new_values' => ['campus_id' => $campusId, 'score' => $request->score, 'description' => $request->description],
                ]);
                break;

            case 'panelistlog_background':
            if ($request->hasFile('panelist_background')) { 
                $filePath = $request->file('panelist_background')->store('backgrounds', 'public');

                $oldBackground = SystemManagement::where('campus_id', 1)
                    ->where('purpose', 'panelistlog_background')
                    ->first();

                if ($oldBackground && $oldBackground->file_path) {
                    Storage::disk('public')->delete($oldBackground->file_path);
                }

                SystemManagement::updateOrCreate(
                    ['campus_id' => 1, 'purpose' => 'panelistlog_background'],
                    ['file_path' => $filePath, 'active' => true, 'content' => null]
                );
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'Admin Updated Panelist Background',
                    'auditable_type' => SystemManagement::class,
                    'auditable_id' => 0,
                    'user_agent' => $request->userAgent(),
                ]);
            }
            break;

        default:
            return back()->with('error', 'Invalid section selected.');

            }
            return redirect()->route('management-policy')
            ->with('success', ucfirst(str_replace('_', ' ', $section)) . ' updated successfully!')
            ->with('active_section', $section); 
    }

    public function downloadManagement($slug)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $item = SystemManagement::where('slug', $slug)->firstOrFail();
        $path = storage_path('app/public/' . $item->file_path);

        if (!file_exists($path)) abort(404, 'File not found.');

        return response()->download($path);
    }
    
    public function reset(Request $request)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
             abort(403, 'Unauthorized access.');
        }

        $campusId = $user->campus_id;
        $section = $request->input('section'); 

        if ($section === 'panelistlog_background') {
            $background = SystemManagement::where('campus_id', $campusId)
                                  ->where('purpose', 'panelistlog_background')
                                  ->first();
            
            if ($background) {
                if ($background->file_path && Storage::disk('public')->exists($background->file_path)) {
                    Storage::disk('public')->delete($background->file_path);
                }
                $background->delete();
            }
            return back()
                ->with('success', '✅ Panelist log-in background has been reset to default.')
                ->with('active_section', 'panelistlog_background');
        }
        return back()->with('error', 'Invalid reset section.');
    }

    public function toggleManagementPolicyStatus(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        $section = $request->input('section');

        switch ($section) {
            case 'thematic_area' :
                $area = ThematicArea::findOrFail($id);
                $area->active = !$area->active;
                $area->save();
                AuditLog::create([
                    'user_id' => Auth::id(),
                    'event' => $area->active ? 'Admin Activated Thematic Area' : 'Admin Deactivated Thematic Area',
                    'auditable_type' => ThematicArea::class,
                    'auditable_id' => $area->id,
                    'new_values' => ['area_name' => $area->area],
                ]);
                return back()->with('success', 
                    $area->active 
                    ? '✅ Thematic Area activated successfully!' 
                    : '❌ Thematic Area deactivated successfully!'
                );
                break;

            case 'college' :
                $college = Colleges::findOrFail($id);
                $college->active = !$college->active;
                $college->save();
                AuditLog::create([
                    'user_id' => Auth::id(),
                    'event' => $college->active ? 'Admin Activated College' : 'Admin Deactivated College',
                    'auditable_type' => Colleges::class,
                    'auditable_id' => $college->id,
                    'new_values'     => ['college_name' => $college->college_name],
                ]);
                return back()->with('success', 
                    $college->active 
                    ? '✅ College/Department activated successfully!' 
                    : '❌ College/Department deactivated successfully!'
                );
                break;

            case 'criteria' :
                $criteria = Criterias::findOrFail($id);
                $criteria->active = !$criteria->active;
                $criteria->save();
                AuditLog::create([
                    'user_id' => Auth::id(),
                    'event' => $criteria->active ? 'Admin Activated Criteria' : 'Admin Deactivated Criteria',
                    'auditable_type' => Criterias::class,
                    'auditable_id' => $criteria->id,
                    'new_values' => ['criteria' => $criteria->criteria],
                ]);
                return back()->with('success', 
                    $criteria->active 
                    ? '✅ Evaluation Criteria activated successfully!' 
                    : '❌ Evaluation Criteria deactivated successfully!'
                );
                break;

            case 'interpretations' :
                $interpretation = Interpretations::findOrFail($id);
                $interpretation->active = !$interpretation->active;
                $interpretation->save();
                AuditLog::create([
                    'user_id' => Auth::id(),
                    'event' => $interpretation->active ? 'Admin Activated Interpretation' : 'Admin Deactivated Interpretation',
                    'auditable_type' => Interpretations::class,
                    'auditable_id' => $interpretation->id,
                    'new_values' => ['interpretation' => $interpretation->final_interpretation],
                ]);
                return back()->with('success', 
                    $interpretation->active 
                    ? '✅ Interpretation activated successfully!' 
                    : '❌ Interpretation deactivated successfully!'
                );
                break;

            case 'rating_legend' :
                $rating_legend = RatingLegend::findOrFail($id);
                $rating_legend->active = !$rating_legend->active;
                $rating_legend->save();
                AuditLog::create([
                    'user_id' => Auth::id(),
                    'event' => $rating_legend->active ? 'Admin Activated Rating Legend' : 'Admin Deactivated Rating Legend',
                    'auditable_type' => RatingLegend::class,
                    'auditable_id' => $rating_legend->id,
                    'new_values' => [
                        'score' => $rating_legend->score,
                        'description' => $rating_legend->description
                    ],
                ]);
                return back()->with('success', 
                    $rating_legend->active 
                    ? '✅ Rating Legend activated successfully!' 
                    : '❌ Rating Legend deactivated successfully!'
                );
                break;
        }
    }
    
    public function callForProposals()
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $callForProposal = CallForProposals::where('campus_id', $user->campus_id)->get()->last();
        $announcementImages = AnnouncementImages::where('announcement_images.call_for_proposals_id', $callForProposal->id)->get();
        $thematicAreas = ThematicArea::where('campus_id', $user->campus_id)->where('active', true)->get();
        return view('logged-pages.urds-pages.call-for-proposals', compact('thematicAreas', 'callForProposal', 'announcementImages'));
    }

    public function showUpdateCallForProposalsForm($id)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $callForProposal = CallForProposals::findOrFail($id);
        if($user->campus_id !== $callForProposal->campus_id){
            abort(403, 'Unauthorized action. You can only edit Call for Proposals for your campus.');
        }

        return view('logged-pages.urds-pages.update-call-for-proposals', compact('callForProposal'));
    }

    public function updateCallForProposals(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $campusId = $user->campus_id;
        $callForProposal = CallForProposals::findOrFail($id);
        if($user->campus_id !== $callForProposal->campus_id){
            abort(403, 'Unauthorized action.');
        }
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:start_date',
            'announcement_images.*' => 'image|mimes:jpeg,png,jpg,svg|min:0|max:20480', 
        ]);

        $callForProposal->update([
            'title' => $validatedData['title'],
            'campus_id' => $campusId,
            'start_date' => $validatedData['start_date'],
            'deadline' => $validatedData['deadline'],
        ]);

        AuditLog::create([
            'user_id'        => $user->id,
            'event'          => 'Admin Updated Call for Proposals',
            'auditable_type' => CallForProposals::class,
            'auditable_id'   => $callForProposal->id,
            'new_values'     => ['deadline' => $validatedData['deadline']],
        ]);

        // Delete old images
        $oldImages = AnnouncementImages::where('call_for_proposals_id', $callForProposal->id)->get();
        foreach ($oldImages as $img) {
            Storage::delete($img->image_path);
            $img->delete();
      }

        // Save new images
        foreach ($request->file('announcement_images') as $image) {
            $path = $image->store('/announcement_images');
            AnnouncementImages::create([
                'campus_id' => $campusId,
                'call_for_proposals_id' => $callForProposal->id,
                'image_path' => $path,
                'link' => 'https://tup-urds-saliksik.com/proposal-tab/proposal-template/submit-proposal', 
            ]);
        }

        //  Notify coordinators and faculty when Call for Proposal becomes active
        if ($callForProposal->start_date <= now() && $callForProposal->deadline >= now()) {
            $campusUsers = User::where('campus_id', $campusId)
                ->whereIn('user_role', ['faculty', 'coordinator'])
                ->get();

            foreach ($campusUsers as $recipient) {
                $isFaculty = $recipient->user_role === 'faculty';

                Notification::create([
                    'title' => '📢 Call for Research Proposals is Now Open!',
                    'content' => $isFaculty
                        ? "The URDS has officially opened the call for research proposals: <strong>{$callForProposal->title}</strong>.<br>Deadline: <strong>{$callForProposal->deadline}</strong>."
                        : "The URDS has officially opened the call for research proposals: <strong>{$callForProposal->title}</strong> for faculty members under your college.",
                    'datetime' => now(),
                    'sender_id' => $user->id,
                    'receiver_id' => $recipient->id,
                    'link' => $isFaculty ? route('proposal.templates') : null,
                    'link_label' => $isFaculty ? 'Click here to submit your proposal' : null,
                ]);
            }
        }

        return redirect()
            ->route('call.for.proposals')
            ->with('success', 'Call for Proposals updated successfully and notifications sent!');
    }
    
    public function updateThematicArea()
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $thematicAreas = ThematicArea::where('campus_id', $user->campus_id)->get();

        return view('logged-pages.urds-pages.thematic-area-update', compact('thematicAreas'));
    }

    public function showAnnouncementImages()
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $campus = Campuses::find($user->campus_id);
        $announcementImages = AnnouncementImages::where('campus_id', $user->campus_id)->get();
        return view('logged-pages.urds-pages.banner-announcements', compact('campus', 'announcementImages'));
    }

    public function uploadAnnouncementImages()
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('logged-pages.urds-pages.upload-banner-announcements');
    }

    public function storeAnnouncementImages(Request $request)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $campusId = $user->campus_id;
        $validatedData = $request->validate([
            'announcementImage' => 'required|image|mimes:jpeg,png,jpg,svg|max:20480',
            'link' => 'nullable|url',
        ]);
        if ($validatedData['link'] === null) {
            $validatedData['link'] = '#';
        }
        $path = $request->file('announcementImage')->store('/announcement_images', 'public');
        $banner = AnnouncementImages::create([
            'campus_id' => $campusId,
            'call_for_proposals_id' => null,
            'image_path' => $path,
            'link' => $validatedData['link'],
        ]);
        AuditLog::create([
            'user_id'        => $user->id,
            'event'          => 'Admin Uploaded Announcement Banner',
            'auditable_type' => AnnouncementImages::class,
            'auditable_id'   => $banner->id,
            'user_agent'     => $request->userAgent(),
            'new_values'     => [
                'image_path' => $path, 
                'link'       => $validatedData['link'] ?: 'N/A'
            ],
        ]);
        return redirect()->route('banner.announcements')->with('success', 'New Banner Announcement uploaded successfully!');
    }

    public function deleteAnnouncementImage(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $image = AnnouncementImages::findOrFail($id);
        $oldPath = $image->image_path;
        // Delete file from storage
        if ($image->image_path && Storage::exists('public/announcement_images' . $image->image_path)) {
            Storage::delete('public/announcement_images' . $image->image_path);
        }

        // Delete from DB
        $image->delete();
        AuditLog::create([
            'user_id'        => $user->id,
            'event'          => 'Admin Deleted Announcement Banner',
            'auditable_type' => AnnouncementImages::class,
            'auditable_id'   => $id,
            'user_agent'     => $request->userAgent(),
            'old_values'     => ['image_path' => $oldPath],
        ]);
        return redirect()->route('banner.announcements')->with('success', 'Banner deleted successfully!');
    }
    
    public function toggleContractStatus(Request $request, $slug)
    {
        $user = Auth::user();
        if ($user->user_role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $research = Research::where('slug', $slug)->firstOrFail();

        $research->contract_submitted = !$research->contract_submitted;
        $research->save();
        AuditLog::create([
            'user_id'        => Auth::id(),
            'event'          => $research->contract_submitted ? 'Admin Marked Contract Submitted' : 'Admin Unmarked Contract',
            'auditable_type' => Research::class,
            'auditable_id'   => $research->id,
            'user_agent'     => $request->userAgent(),
        ]);
        return back()->with('success', 
            $research->contract_submitted 
            ? '✅ Research Contract submitted!' 
            : '❌ Research Contract not yet submitted!'
        );
    }
}