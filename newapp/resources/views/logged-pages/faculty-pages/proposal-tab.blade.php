@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

    {{-- handle session('success') and validation errors --}}
    <x-flash-message key="success" :show-errors="true" />
    {{-- handle separate session('error') messages--}}
    <x-flash-message key="error" :show-errors="false" />

    <div class="call-for-proposal-announcement">
        <p class="call-for-proposal-announcement-text"><strong>Call for Proposals Status:</strong> <span style="color:#c82333;">{{ $callForProposalStatus }}</span></p>
        <p class="call-for-proposal-announcement-text"><strong>Submission Period:</strong> <span style="color:#c82333;">
            @if($callForProposal)
                {{ date('F j, Y', strtotime($callForProposal->start_date)) }}
                to
                {{ date('F j, Y', strtotime($callForProposal->deadline)) }}
            @else
                N/A
            @endif
            </span>
        </p>
    </div> 

<div class="proposal-container-1" id="no-caret">
    {{-- Submit Proposal (active/highlighted) --}}
    <a href="{{ route('proposal.templates') }}" 
       class="proposal-item-1 active-card">
        <img src="{{ asset('images/submit_proposal.png') }}" 
             alt="Submit Proposal" 
             class="proposal-icon" 
             id="submit-proposal-icon">
        <div class="proposal-container-p">Submit Proposal</div>
    </a>

    {{-- All Submissions --}}
    <a href="{{ route('proposal.submissions', ['view' => 'allSubmissions']) }}" class="proposal-item-1">
        <img src="{{ asset('images/all_submission.png') }}" 
             alt="All Submissions" 
             class="proposal-icon">
        @if($allSubmissions !== 0)
            <div class="all-sub-count" style="font-size: 2rem" id="list-of-proposal-count">
                {{ $allSubmissions }}
            </div>
        @endif
        <div class="proposal-container-p">All Submissions</div>
    </a>
</div>

<div class="proposal-container-2" id="no-caret">
    {{-- Draft --}}
    <a href="{{ route('list.of.drafts', ['view' => 'drafts']) }}" class="proposal-item-2">
        <img src="{{ asset('images/draft.png') }}" alt="Draft" class="proposal-icon">
        @if($allDraft !== 0)
            <div class="all-sub-count" style="font-size: 2rem" id="draft-count">
                {{ $allDraft }}
            </div>
        @endif
        <div class="proposal-container-p">Draft</div>
    </a>

    {{-- For Revision --}}
    <a href="{{ route('proposal.revisions' , ['view' => 'forRevision']) }}" class="proposal-item-2">
        <img src="{{ asset('images/revision.png') }}" 
             alt="For Revision" 
             class="proposal-icon">
        @if($allForRevision !== 0)
            <div class="all-sub-count" style="font-size: 2rem" id="for-revision-count">
            {{ $allForRevision }}
            </div>
        @endif
        <div class="proposal-container-p">For Revision</div>
    </a>

    {{-- FReconsidered --}}
    <a href="{{ route('proposal.reconsidered' , ['view' => 'reconsidered']) }}" class="proposal-item-2">
        <img src="{{ asset('images/terminated.png') }}" 
             alt="Reconsidered" 
             class="proposal-icon">
        @if($allReconsidered !== 0)
            <div class="all-sub-count" style="font-size: 2rem" id="for-revision-count">
            {{ $allReconsidered }}
            </div>
        @endif
        <div class="proposal-container-p">Reconsidered</div>
    </a>
</div>

@endsection
