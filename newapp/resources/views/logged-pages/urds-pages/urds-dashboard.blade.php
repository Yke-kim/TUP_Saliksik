@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

<div class="welcome" id="urds-welcome">Welcome {{ Auth::user()->campus_id ? Auth::user()->campus->campus_name : 'N/A'}} Admin!</div>
<div class="urds-container-1" id="no-caret">
    {{-- Call for Proposals --}}
    <a href="#" class="urds-box1" id="call-for-proposals">
        <div>Call for Proposals: <br><span style="color:#c82333;" class="urds-box1-text">{{ $status }}</span> </div>
        <div class="urds-cfp-text">Date: <br><span style="color:#c82333;" class="urds-box1-text"> {{ $callForProposal->start_date }} to {{ $callForProposal->deadline }} </span></div>
        <div>
            <button type="button" class="btn btn-update" onclick="window.location.href='{{ route('call.for.proposals') }}'">
                Update
            </button>
        </div>
    </a>
    {{-- Banner Announcements --}}
    <a href="{{ route('banner.announcements') }}" class="urds-box1" id="banner-announcements-container">
        <div class="panelist-text">Banner Announcement</div>
    </a>
    {{-- Research with Updates --}}
    <a href="{{ route('urds.list.research', ['filter' => 'ongoing-update']) }}" class="urds-box1" id="urds-research-with-updates">
        @if($researchWithUpdate !== 0)
            <div class="urds-sub-count" id="list-of-proposal-count">
                {{ $researchWithUpdate }}
            </div>
        @endif
        <div class="urds-box-title">Research with Updates</div>
    </a>

    {{-- All Research --}}
    <a href="{{ route('urds.list.research') }}" class="urds-box1" id="urds-all-research">
        <div class="panelist-text">All Research</div>
    </a>

</div>


<div class="urds-container-2" id="no-caret">

    {{-- Total User in Campus --}}
    <a href="{{ route('urds.users.management') }}" class="urds-box1" id="urds-total-user-in-campus">
        <div class="urds-box-title">Users in Campus</div>
    </a>

    {{-- Pending Coordinator Verification --}}
    <a href="{{ route('user-acc-management.pending') }}" class="urds-box1" id="urds-pending-coordinator-verification">
        @if($pendingCoordinatorCount !== 0)    
            <div class="urds-sub-count" id="list-of-proposal-count">
                {{ $pendingCoordinatorCount }}
            </div>
        @endif
        <div class="urds-box-title">Pending Coordinator Verification</div>
    </a>

    {{-- Pending Research Proposal for Approval --}}
    <a href="{{ route('list.for.approval.proposals', ['view' => 'forApproval']) }}" class="urds-box1" id="urds-pending-research-proposal-for-approval">
        @if($proposalCount !== 0)
            <div class="urds-sub-count" id="list-of-proposal-count">
                {{ $proposalCount }}
            </div>
        @endif
        <div class="urds-box-title">Pending Research Proposal for Approval</div>
    </a>
    
    {{-- Research Panelist Account --}}
    <a href="{{ route('list.panelist') }}" class="urds-box1" id="panelist-accounts">
        <div class="panelist-text">Research Panelist Accounts</div>
    </a>

    {{-- Research Colloquium Results --}}
    <a href="{{ route('view.rated.proposals', ['view' => 'ratedProposal']) }}" class="urds-box1" id="panelist-accounts">
        @if($proposalResearchColloquium !== 0)
            <div class="urds-sub-count" id="list-of-proposal-count">
                {{ $proposalResearchColloquium }}
            </div>
        @endif
        <div class="panelist-text">Proposals in Research Colloquium</div>
    </a>

    {{-- Ongoing Research --}}
    <a href="{{ route('panelist.with.ratings') }}" class="urds-box1" id="urds-panelist-for-printing">
        <div class="panelist-text">Panelist Proposal Ratings for Printing</div>
    </a>
</div>

<div class="urds-container-3" id="no-caret">

    {{-- DASHBOARD 1 --}}
    <div class="urds-box3" id="urds-college-user-chart">
        <div class="urds-title-analytics">Campus Users</div>
        <canvas id="collegeUserChart"></canvas>
    </div>
    
    {{-- DASHBOARD 2  --}}
    <div class="urds-box3" id="urds-proposal-summary">
        <div class="urds-title-analytics">Proposal Submissions</div>
        <canvas id="proposalSummary"></canvas>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.PROPOSAL_STATUS = @json($proposalStatusSummary);
    window.USERS_PER_COLLEGE = @json($usersPerCollege);
</script>
@endpush