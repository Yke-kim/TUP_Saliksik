@extends('layouts.app')

@section('title', 'View Research')

@section('content')
@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Route;

    $user = Auth::user();
    $role = $user->user_role;

    // Default route is "previous"
    $backRoute = url()->previous();
    $backLabel = 'Previous Page';

    // Initialize role routes
    $roleRoutes = [];

    if ($role === 'admin') {
        $roleRoutes['admin'] = 'urds.list.research';
    }
    elseif ($role === 'coordinator') {
        $roleRoutes['coordinator'] = 'coordinator.list.research';
    } 
    elseif ($role === 'faculty') {
        $roleRoutes['faculty'] = 'faculty.list.research';
    }

    // If a mapped route exists for the role, use it with view parameter
    if (isset($roleRoutes[$role]) && Route::has($roleRoutes[$role])) {
        $backRoute = route($roleRoutes[$role]);
    }
@endphp

    {{-- This single line will handle session('success') AND validation errors ($errors->any()) --}}
    <x-flash-message key="success" :show-errors="true" />

    {{--This line will handle your separate session('error') messages --}}
    <x-flash-message key="error" :show-errors="false" />


<x-back-button :href="$backRoute"/>

<div class="stepper-container">
    <div class="stepper-item completed">
        <div class="step-content">
            <span class="step-title">Download File Templates</span>
        </div>
        <div class="arrow-shape"></div>
    </div>
    
    <div class="stepper-item {{ in_array($research->proposal_status_id, [1, 2, 3]) ? 'active' : ($research->proposal_status_id >= 4 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Research Submission</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($research->proposal_status_id, [4, 5]) ? 'active' : ($research->proposal_status_id > 5 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Coordinator Evaluation</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ $research->proposal_status_id == 6 ? 'active' : ($research->proposal_status_id > 6 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">URDS Evaluation</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($research->proposal_status_id, [7, 8]) ? 'active' : ($research->proposal_status_id > 8 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">In Research Colloquium</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($research->proposal_status_id, [9, 10]) ? 'active' : ($research->proposal_status_id > 10 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Approved/ <br> Reconsidered</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($research->proposal_status_id, [11]) ? 'active' : ($research->proposal_status_id > 11 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Ongoing Research</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($research->proposal_status_id, [12, 13, 14]) ? 'active' : ($research->proposal_status_id > 14 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Ongoing with Update</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($research->proposal_status_id, [15]) ? 'active' : '' }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Completed Research</span>
        </div>
    </div>
</div>

<div class="container">
    <h2>{{ $research->title }}</h2>
    <p><strong>Reference No:</strong> RP-{{ str_pad($research->id, 5, '0', STR_PAD_LEFT) }}-{{ $research->created_at->format('y') }}</p>
    <p><strong>Submitted by:</strong> {{ $research->user->first_name }} {{ $research->user->middle_name }} {{ $research->user->last_name }}</p>
    <p><strong>Status:</strong> {{ $research->proposal_status->status_name }}</p>
    <p><strong>Duration:</strong> {{ $research->duration_months }} Months</p>
    <p><strong>Approved Budget:</strong> PHP {{ number_format($research->budget, 2) }}</p>
    <p><strong>Date Started:</strong> {{ $research->date_started }}</p>
    @if($research->proposal_status_id === 15)
        <p><strong>Date Completed:</strong> {{ $research->date_completed ?? 'N/A' }}</p>
    @endif
    <p><strong>Thematic Area:</strong> {{ $research->thematic_area->area }}</p>
    <p><strong>Description:</strong> {{ $research->description }}</p>

    {{-- Admin Contract Submission Button --}}
    <p><strong>Research Contract:</strong> {!! $research->contract_submitted ? 'Submitted' : 'Not Yet Submitted' !!}</p>
    @if($user->user_role === 'admin' && in_array($research->proposal_status_id, [11,12,13,14]))
        <div class="update-btn>container">
            <form action="{{ route('urds.research.contract.submit', $research->slug) }}" method="POST">
                @csrf
                <button type="submit" class="btn-download">
                    {{ !$research->contract_submitted ? 'Mark Research Contract as Submitted' : 'Mark Research Contract as Not Yet Submitted' }}
                </button>
                <input type="hidden" name="section" value="contract">
            </form>
        </div>
    @endif

    @if($user->user_role === 'faculty' && in_array($research->proposal_status_id, [11,12,13,14,15]))
        <div class="mt-3">
            <a href="{{ route('research.download.congratulatory', $research->slug) }}" 
            class="btn-download">
               ⬇ Download Congratulatory Letter
            </a>
        </div>
    @endif

    <h4>Proponents</h4>
    <ul class="proponents-list">
        @foreach ($research->proponents as $proponent)
            <li>
                {{ $proponent->name }}
                ({{ $proponent->category->category ?? 'No Category' }})
            </li>
        @endforeach
    </ul>

    <h4>Uploaded Files</h4>
    @php
        // Filter out Word files for non-admin users and non-faculty users
        $filteredFiles = ($user->user_role === 'admin' || $user->user_role === 'faculty')
            ? $files
            : $files->where('purpose', '!=', 'research_proposal_word');

        $groupedFiles = $filteredFiles->groupBy('purpose');
    @endphp

    @foreach ($groupedFiles as $purpose => $fileGroup)
        <div class="mb-3">
            @if($purpose === 'research_proposal')
                <p><strong>Detailed Research Proposal PDF File:</strong></p>
            @elseif($purpose === 'research_proposal_word')
                <p><strong>Detailed Research Proposal Word File:</strong></p>
            @elseif($purpose === 'project_procurement_management_plan')
                <p><strong>Project Procurement Management Plan PDF File(s):</strong></p>
            @elseif($purpose === 'purchase_request')
                <p><strong>Purchase Request PDF File(s):</strong></p>
            @elseif($purpose === 'similarity_check')
                <p><strong>Similarity Check PDF File:</strong></p>
            @elseif($purpose === 'ai_check')
                <p><strong>AI Check PDF File:</strong></p>
            @elseif($purpose === 'progress_report')
                <p><strong>Research Progress Report PDF File(s):</strong></p>
            @elseif($purpose === 'terminal_report')
                <p><strong>Research Terminal Report PDF File:</strong></p>
            @endif

            <ul>
                @foreach ($fileGroup as $file)
                    <li>
                        <a href="{{ route('files.download', $file->slug) }}" class="btn-download">⬇ Download File</a>
                        <a href="{{ route('files.view', $file->slug) }}" target="_blank" class="btn-view">🔍 View File</a>
                        <span class="text-muted small">Uploaded on: {{ $file->created_at->format('M d, Y') }} | {!! $file->verified ? 'Verified <i class="bi bi-patch-check-fill text-success"></i>' : '<p class="pending-verification">Pending Verification</p>' !!} </span>
                        @if($user->user_role === 'faculty' && ($research->proposal_status_id === 12 && !$file->verified))
                            <form id="file-delete-{{ $file->id }}"
                                action="{{ route('files.delete', ['slug' => $research->slug, 'fileSlug' => $file->slug]) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                                <a type="submit"
                                        class="delete-btn"
                                        id="delete-file">
                                    🗑 Delete
                            </a>
                            </form>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach


        @php
            $user = Auth::user();
        @endphp

        {{-- Show existing remark --}}
        @if(($user->user_role === 'faculty' && in_array($research->proposal_status_id, [11,12,15])) ||
            ($user->user_role === 'coordinator' && $research->proposal_status_id === 13) ||
            ($user->user_role === 'admin' && $research->proposal_status_id === 14))
            @if($research->remarks)
                <div class="received-remark">
                    <label><i class="bi bi-chat-left-quote me-1"></i>Remarks:</label>
                    <div class="remark-text">
                        {{ $research->remarks->remark }}
                    </div>
                </div>
            @endif
        @endif
    </ul>

    @if($user->user_role === 'faculty' && $research->proposal_status_id === 11)
        <h4>Downloadable File Templates</h4>
        <ul>
            <p><strong>Research Contract Template:</strong></p>
            <a href="{{ asset('storage/' . $systemData['research_contract_template']->file_path) }}" download="Research_Contract_Agreement_Template.docx" class="btn-download">⬇ Download File</a>
            <p><strong>Research Progress Report Template:</strong></p>
            <a href="{{ asset('storage/' . $systemData['progress_report_template']->file_path) }}" download="Research_Progress_Report_Template.docx" class="btn-download">⬇ Download File</a>
            <p><strong>Research Terminal Report Template:</strong></p>
            <a href="{{ asset('storage/' . $systemData['terminal_report_template']->file_path) }}" download="Research_Terminal_Report_Template.docx" class="btn-download">⬇ Download File</a>
        </ul>
    @endif

    @if($user->user_role === 'faculty' && $research->proposal_status_id === 12)
        <h4>Unverified Research Update File/s will be deleted upon Submitting New Research Update.</h4>
    @endif

    {{-- Faculty Update Option --}}
    @if($user->user_role === 'faculty' && in_array($research->proposal_status_id, [11, 12]))
            <div class="update-btn-container">
            <a href="{{ route('research.update', $research->slug) }}" class="btn btn-primary">
                Update Research
            </a>
        </div>
    @endif

    {{-- Approval Form Section --}}
    @if(($user->user_role === 'coordinator' && $research->proposal_status_id === 13) || 
        ($user->user_role === 'admin' && $research->proposal_status_id === 14))
        
        @if($user->user_role === 'coordinator' && $research->proposal_status_id === 13)
            <form action="{{ route('coordinator.research.update.verification', $research->slug) }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @elseif($user->user_role === 'admin' && $research->proposal_status_id === 14)
            <form action="{{ route('urds.research.update.verification', $research->slug) }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @endif
        @csrf

        <h4>Check Uploaded Files for Research Update with Pending Verification</h4>

        {{-- Remarks --}}
        @if(($user->user_role === 'coordinator' && $research->proposal_status_id === 13) || ($user->user_role == 'admin' && $research->proposal_status_id === 14))
            <div class="remark-container mt-4">
                <label for="remark">Remarks</label>
                <textarea 
                    name="remark" 
                    id="remark" 
                    rows="2" 
                    placeholder="Enter your remarks here..."
                ></textarea>
            </div>
        @endif
        {{-- Action Buttons --}}
        <div class="flex" id="for-approval-revision-button">
            @if($research->proposal_status_id === 13)
                <button type="submit" name="action" value="revise" class="return" id="view-research-revision-button">
                    RETURN FOR RESEARCH UPDATE REVISION
                </button>
                <button type="submit" name="action" value="approve" class="btn-approve" id="view-research-revision-button">
                    ENDORSE RESEARCH UPDATE FOR APPROVAL
                </button>
            @elseif($research->proposal_status_id === 14)
                <button type="submit" name="action" value="revise" class="return" id="view-research-revision-button">
                    RETURN FOR RESEARCH UPDATE REVISION
                </button>
                <button type="submit" name="action" value="approve" class="btn-approve" id="view-research-revision-button">
                    VERIFY AND APPROVE RESEARCH UPDATE
                </button>
            @endif
        </div>
        </form>
    @endif
</div>
        
@endsection
