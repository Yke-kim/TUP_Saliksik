@extends('layouts.app')

@section('title', 'View Proposal')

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
        switch ($proposal->proposal_status_id){
            case 6:
                $roleRoutes['admin'] = 'list.for.approval.proposals';
                $view = 'forApproval';
                break;
            case 7:
                $roleRoutes['admin'] = 'view.rated.proposals';
                $view = 'ratedProposal';
                break;
            case 8:
                $roleRoutes['admin'] = 'view.rated.proposals';
                $view = 'ratedProposal';
                break;
        }
    } 
    elseif ($role === 'coordinator') {
        switch ($proposal->proposal_status_id) {
            case 4:
                $roleRoutes['coordinator'] = 'list.pending.proposals';
                $view = 'forEvaluation';
                break;
            case 5:
                $roleRoutes['coordinator'] = 'list.pending.proposals';
                $view = 'forEvaluation';
                break;
            case 9:
                $roleRoutes['coordinator'] = 'list.returned.proposals';
                $view = 'returnedProposals';
                break;
        }
    } 
    elseif ($role === 'faculty') {
        switch ($proposal->proposal_status_id) {
            case 2:
                $roleRoutes['faculty'] = 'list.of.drafts';
                $view = 'drafts';
                break;
            case 3:
                $roleRoutes['faculty'] = 'proposal.revisions';
                $view = 'forRevision';
                break;
            case 10:
                $roleRoutes['faculty'] = 'proposal.reconsidered';
                $view = 'reconsidered';
                break;
            case 4:
                $roleRoutes['faculty'] = 'proposal.submissions';
                $view = 'allSubmissions';
                break;
            case 5:
                $roleRoutes['faculty'] = 'proposal.submissions';
                $view = 'allSubmissions';
                break;
            case 6:
                $roleRoutes['faculty'] = 'proposal.submissions';
                $view = 'allSubmissions';
                break;
            case 7:
                $roleRoutes['faculty'] = 'proposal.submissions';
                $view = 'allSubmissions';
                break;
            case 8:
                $roleRoutes['faculty'] = 'proposal.submissions';
                $view = 'allSubmissions';
                break;
            default:
                $view = null;
        }
    }

    // If a mapped route exists for the role, use it with view parameter
    if (isset($roleRoutes[$role]) && Route::has($roleRoutes[$role])) {
        $params = [];
        if (!empty($view)) {
            $params['view'] = $view; // Adds ?view=drafts, etc.
        }
        $backRoute = route($roleRoutes[$role], $params);
    }
@endphp

<x-flash-message key="success" :show-errors="true" />

<x-back-button :href="$backRoute"/>

<div class="stepper-container">
    <div class="stepper-item completed">
        <div class="step-content">
            <span class="step-title">Download File Templates</span>
        </div>
        <div class="arrow-shape"></div>
    </div>
    
    <div class="stepper-item {{ in_array($proposal->proposal_status_id, [1, 2, 3]) ? 'active' : ($proposal->proposal_status_id >= 4 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Research Submission</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($proposal->proposal_status_id, [4, 5]) ? 'active' : ($proposal->proposal_status_id > 5 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Coordinator Evaluation</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ $proposal->proposal_status_id == 6 ? 'active' : ($proposal->proposal_status_id > 6 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">URDS Evaluation</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($proposal->proposal_status_id, [7, 8]) ? 'active' : ($proposal->proposal_status_id > 8 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">In Research Colloquium</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($proposal->proposal_status_id, [9, 10]) ? 'active' : ($proposal->proposal_status_id > 10 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Approved/ <br> Reconsidered</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($proposal->proposal_status_id, [11]) ? 'active' : ($proposal->proposal_status_id > 11 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Ongoing Research</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($proposal->proposal_status_id, [12, 13, 14]) ? 'active' : ($proposal->proposal_status_id > 14 ? 'completed' : '') }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Ongoing with Update</span>
        </div>
        <div class="arrow-shape"></div>
    </div>

    <div class="stepper-item {{ in_array($proposal->proposal_status_id, [15]) ? 'active' : '' }}">
        <div class="arrow-cutout"></div>
        <div class="step-content">
            <span class="step-title">Completed Research</span>
        </div>
    </div>
</div>

<div class="container">
    <h2>{{ $proposal->title }}</h2>
    <p><strong>Reference No:</strong> RP-{{ str_pad($proposal->id, 5, '0', STR_PAD_LEFT) }}-{{ $proposal->created_at->format('y') }}</p>
    @if($proposal->old_research_id && $proposal->previousProposal)
        <p><strong>Based on Reconsidered Proposal Ref. No:</strong> RP-{{ str_pad($proposal->previousProposal->id, 5, '0', STR_PAD_LEFT) }}-{{ $proposal->previousProposal->created_at->format('y') }}</p> 
    @endif
    <p><strong>Submitted by:</strong> {{ $proposal->user->first_name }} {{ $proposal->user->middle_name }} {{ $proposal->user->last_name }}</p>
    <p><strong>Status:</strong> {{ $proposal->proposal_status->status_name }}</p>
    <p><strong>Proposed Budget:</strong> PHP {{ number_format($proposal->budget, 2) }}</p>
    <p><strong>Duration:</strong> {{ $proposal->duration_months }} Months</p>
    <p><strong>Thematic Area:</strong> {{ $proposal->thematic_area->area }}</p>
    <p><strong>Description:</strong> {{ $proposal->description }}</p>

    <h4>Proponents</h4>
    <ul class="proponents-list">
        @foreach ($proposal->proponents as $proponent)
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
                <p><strong>Project Procurement Management Plan PDF File:</strong></p>
            @elseif($purpose === 'purchase_request')
                <p><strong>Purchase Request PDF File:</strong></p>
            @elseif($purpose === 'similarity_check')
                <p><strong>Similarity Check PDF File:</strong></p>
            @elseif($purpose === 'ai_check')
                <p><strong>AI Check PDF File:</strong></p>
            @endif

            <ul>
                @foreach ($fileGroup as $file)
                    <li>
                        <a href="{{ route('files.download', $file->slug) }}" class="btn-download">⬇ Download File</a>
                        <a href="{{ route('files.view', $file->slug) }}" target="_blank" class="btn-view">🔍 View File</a>
                        <span class="text-muted small">Uploaded on: {{ $file->created_at->format('M d, Y') }} | {!! $file->verified ? 'Verified <i class="bi bi-patch-check-fill text-success"></i>' : '<p class="pending-verification">Pending Verification</p>' !!} </span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach

        {{-- Show existing remark for Faculty (status = 3, 10) or Coordinator (status = 5) --}}
        @if(
            (auth()->user()->user_role === 'faculty' && in_array($proposal->proposal_status_id, [3, 10])) ||
            (auth()->user()->user_role === 'coordinator' && ($proposal->proposal_status_id === 5 || $proposal->proposal_status_id === 9)) ||
            (auth()->user()->user_role === 'admin' && $proposal->proposal_status_id === 6)
        )
            @if($proposal->remarks)
                <div class="received-remark">
                    <label><i class="bi bi-chat-left-quote me-1"></i>Remarks:</label>
                    <div class="remark-text">
                        {{ $proposal->remarks->remark }}
                    </div>
                </div>
            @endif
        @endif
    </ul>

    {{-- Approval Form Section --}}
    @if((auth()->user()->user_role === 'coordinator' && ($proposal->proposal_status_id === 4 || $proposal->proposal_status_id === 5 || $proposal->proposal_status_id === 9 || $proposal->proposal_status_id === 10)) || 
        (auth()->user()->user_role === 'admin' && $proposal->proposal_status_id === 6))
        
        @if(auth()->user()->user_role === 'coordinator' && ($proposal->proposal_status_id === 4 || $proposal->proposal_status_id === 5))
            <form action="{{ route('submit.Mark.For.Proposal', $proposal->slug) }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @elseif(auth()->user()->user_role === 'admin' && $proposal->proposal_status_id === 6)
            <form action="{{ route('u.submit.mark.for.proposal', $proposal->slug) }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @endif
        @csrf

        {{-- Uploads --}}
        @if((auth()->user()->user_role === 'coordinator' && ($proposal->proposal_status_id === 4 || $proposal->proposal_status_id === 5)) || (auth()->user()->user_role == 'admin' && $proposal->proposal_status_id === 6))
            @php
            if (isset($proposal)) {
                $required_file1 = $proposal->files->firstWhere('purpose', 'similarity_check');
                $required_file2 = $proposal->files->firstWhere('purpose', 'ai_check');
            } else {
                $required_file1 = $required_file2 = null;
            }
            @endphp

            <div>
                <p class="proposal-box1"><span> <strong style="color: #c41f3b;">Note:</strong> {{ $evaluationNote->content }}</span></p>
            </div>

            <div class="upload-box">
                <label for="required_file1">Similarity Checker (PDF):</label>
                <input type="file" name="required_file1" id="required_file1" accept="application/pdf" {{ $required_file1 ? '' : 'required' }}>
            </div>

            <div class="upload-box">
                <label for="required_file2">AI Checker (PDF):</label>
                <input type="file" name="required_file2" id="required_file2" accept="application/pdf" {{ $required_file2 ? '' : 'required' }}>
            </div>
        @endif

        {{-- Redesigned Remarks Field --}}
        @if((auth()->user()->user_role === 'coordinator' && ($proposal->proposal_status_id === 4 || $proposal->proposal_status_id === 5)) || (auth()->user()->user_role === 'admin' && ($proposal->proposal_status_id === 6 || $proposal->proposal_status_id === 8)))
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
            @if($proposal->proposal_status_id === 4 || $proposal->proposal_status_id === 5)
                <button type="submit" name="action" value="revise" class="return">
                    RETURN FOR REVISION
                </button>
                <button type="submit" name="action" value="approve" class="btn-approve">
                    ENDORSE FOR APPROVAL
                </button>
            @elseif($proposal->proposal_status_id === 6)
                <button type="submit" name="action" value="revise" class="return">
                    RETURN FOR REVISION
                </button>
                <button type="submit" name="action" value="approve" class="btn-approve">
                    SUBMIT FOR RESEARCH COLLOQUIUM
                </button>
            @endif
        </div>
        </form>

        <div class="text-center my-3">
            @if(auth()->user()->user_role === 'coordinator' && $proposal->proposal_status_id === 9)
                <br>
                <a href="{{ route('return.To.Faculty', $proposal->slug) }}" class="btn-approve" id="rated-button">
                    RATED, RETURN FOR PROPOSAL REVISION
                </a>
            @endif
        </div>
    @endif

    {{-- Faculty Edit Option --}}
    @if(auth()->user()->user_role === 'faculty' && $proposal->proposal_status_id === 3)
        <div class="update-btn-container">
            <a href="{{ route('edit.draft', $proposal->slug) }}" class="btn btn-primary">
                Update Proposal
            </a>
        </div>
    @endif

    {{-- Faculty Reconsidered Proposal --}}
    @if(auth()->user()->user_role === 'faculty' && $proposal->proposal_status_id === 10)
        <div class="update-btn-container">
            <a href="{{ route('proposal-pages.submit-proposal', $proposal->slug) }}" class="btn btn-primary">
                Create New Proposal based on Reconsidered Proposal
            </a>
        </div>
    @endif
    
    {{-- Panelist Ratings Section (Admin only, Status = 7) --}}
    @if(auth()->user()->user_role === 'admin' && in_array($proposal->proposal_status_id, [7, 8]))
        <div class="card-body">
            <br>
            <h4 class="mb-3 font-bold text-lg" id="panelist-rating-title">Panelist Ratings</h4>
            <div class="card" id="panelist-rating-table-container">   
                @if($proposal->ratings->isEmpty())
                    <p>No panelists have rated this proposal yet.</p>
                @else
                <table class="table table-bordered w-full border-collapse">
                    <thead>
                        <tr>
                            <th style="width: 15%">Panelist Name</th>
                            <th style="width: 10%">Average Rating</th>
                            <th style="width: 55%">Comments</th>
                            <th style="width: 15%">Date Rated</th>
                            <th style="width: 5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proposal->ratings as $rating)
                            <tr>
                                <td>{{ $rating->panelists->first_name }} {{ $rating->panelists->last_name }}</td>
                                <td>{{ $rating->average_rating ?? 'N/A' }}</td>
                                <td>{{ $rating->comments ?? 'No Comment' }}</td>
                                <td>{{ $rating->created_at->format('F d, Y h:i A') }}</td>
                                <td>
                                    <a href="{{ route('admin.view.panelist.rating', [$proposal->slug, $rating->slug]) }}" class="btn btn-warning text-white px-4 rounded-pill">
                                    View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    {{-- Add the total average row here --}}
                    @php
                        $overallAverage = $proposal->ratings->avg('average_rating') ?? 0;
                        $evaluationInterpretation = \App\Models\Interpretations::where('campus_id', $user->campus_id)->where('start_range', '<=', $overallAverage)
                            ->where('end_range', '>=', $overallAverage)
                            ->value('final_interpretation') ?? 'N/A';
                    @endphp
                    @if($proposal->ratings->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th colspan="1" class="text-right">Overall Average</th>
                                <th colspan="1">{{ number_format($overallAverage, 2) }}</th>
                                <th colspan="3"></th>
                            </tr>
                            <tr>
                                <td colspan="1" class="text-right">Final Interpretation</td>
                                <td colspan="4">{{ $evaluationInterpretation }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
                @endif
            </div>
        </div>

        @if($user->user_role === 'admin' && ($proposal->proposal_status_id === 7 && $proposal->ratings->count() > 0))
            <div class="update-btn-container">
                <form action="{{ route('urds.mark.proposal.rated', $proposal->slug) }}" method="POST">
                    @csrf

                    <div class="proceed-check">
                        <input type="checkbox" id="proceed-checkbox" required>
                        <span class="span-proceed">After double checking, the proposal should have been marked as rated.</span>
                    </div>

                    <button id="submit-btn" type="submit" class="btn btn-success" disabled>
                        Mark as Rated
                    </button>
                </form>
            </div>
        @endif

        <form action="{{ route('u.submit.mark.for.proposal', $proposal->slug) }}" method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf

            @php
                $overallAverage = $proposal->ratings->avg('average_rating') ?? 0;
                $evaluationInterpretation = \App\Models\Interpretations::where('campus_id', $user->campus_id)->where('start_range', '<=', $overallAverage)
                    ->where('end_range', '>=', $overallAverage)
                    ->value('final_interpretation') ?? 'N/A';
            @endphp

            @if($proposal->proposal_status_id === 8)
                <div class="remark-container mt-4">
                    <label for="remark">Remarks</label>
                    <textarea 
                        name="remark" 
                        id="remark" 
                        rows="2" 
                        placeholder="Copy panelist comments here for researcher reference..."
                    ></textarea>
                </div>
            @endif

            {{-- Action Buttons --}}

            <div class="flex space-x-4 mt-4" id="for-approval-revision-button">
                @if($proposal->proposal_status_id === 8 && $overallAverage <= 3.49 )
                    <button type="submit" name="action" value="revise" class="return">
                        RETURN PROPOSAL FOR REVISION
                    </button>
                @elseif($proposal->proposal_status_id === 8 && $overallAverage >= 3.5 )
                    <button type="submit" name="action" value="approve" class="btn-approve">
                        APPROVE AND RETURN PROPOSAL
                    </button>
                @endif
            </div>
        </form>
    @endif

</div>
@endsection
