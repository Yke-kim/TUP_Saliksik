@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')
<div id = "urds-welcome" class="welcome1">
 Welcome, {{ Auth::user()->campus_id ? Auth::user()->campus->campus_name : 'N/A'}} {{ Auth::user()->college_id ? Auth::user()->college->college_name : 'N/A'}} Research Coordinator!</>
</div>
 <div class="coordinator-container-1" id="no-caret">

    {{-- Faculty Users --}}
    <a href="{{ route('coordinator.users.management') }}" class="coordinator-box1">
        <div class="coordinator-box-title">Faculty Users</div>
    </a>
    
    {{-- Pending Faculty Verification --}}
    <a href="{{ route('user-acc-management.pending') }}" class="coordinator-box1">
        @if($pendingUserCount !== 0)
            <div class="coordinator-sub-count" id="list-of-proposal-count">
                {{ $pendingUserCount }}
            </div>
        @endif
        <div class="coordinator-box-title">Pending Faculty Researcher Verification</div>
    </a>

    {{-- Pending Research Proposal for Approval --}}
    <a href="{{ route('list.pending.proposals', ['view' => 'forEvaluation']) }}" class="coordinator-box1">
        @if($proposalCount !== 0)
            <div class="coordinator-sub-count" id="list-of-proposal-count">
                {{ $proposalCount }}
            </div>
        @endif
        <div class="coordinator-box-title">Pending Research Proposal for Evaluation</div>
    </a>

    {{-- Rated and Returned --}}
    <a href="{{ route('list.returned.proposals', ['view' => 'returnedProposals']) }}" class="coordinator-box1">
        @if($returnedProposalCount !== 0)    
            <div class="coordinator-sub-count" id="list-of-proposal-count">
                {{ $returnedProposalCount }}
            </div>
        @endif
        <div class="coordinator-box-title">Rated and Returned Proposals</div>
    </a>

    {{-- Research with Updates --}}
    <a href="{{ route('coordinator.list.research', ['filter' => 'ongoing-update']) }}" class="coordinator-box1">
        @if($researchWithUpdate !== 0)    
            <div class="coordinator-sub-count" id="list-of-proposal-count">
                {{ $researchWithUpdate }}
            </div>
        @endif
        <div class="coordinator-box-title">Research with Updates</div>
    </a>

    {{-- All Research --}}
    <a href="{{ route('coordinator.list.research') }}" class="coordinator-box1">
        <div class="panelist-text">All Research</div>
    </a>
    

</div>

<div class="coordinator-container-3" id="no-caret">
    {{-- DASHBOARD 1 --}}
    <div class="coordinator-box3">
        <div class="coordinator-title-analytics">Faculty Users</div>
        <canvas id="facultyUserChart"></canvas>
    </div>
    
    {{-- DASHBOARD 2  --}}
    <div class="coordinator-box3" id="coordinator-title-analytic">
        <div class="coordinator-title-analytics">Proposal Submissions</div>
        <canvas id="proposalSummary"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.TOTAL_ACCOUNTS = @json($totalAccounts);
    window.MALE_COUNT = @json($maleCount);
    window.FEMALE_COUNT = @json($femaleCount);
    window.PROPOSAL_STATUS = @json($proposalStatusSummary);
</script>
@endpush