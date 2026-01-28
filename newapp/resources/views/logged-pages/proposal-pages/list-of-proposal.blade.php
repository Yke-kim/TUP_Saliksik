@extends('layouts.app')

{{-- Title Section --}}
@if(!empty($view))
    @switch($view)
        @case('allSubmissions') @section('title', 'All Submissions') @break
        @case('forRevision') @section('title', 'For Revision') @break
        @case('drafts') @section('title', 'Draft Proposals') @break
        @case('forEvaluation') @section('title', 'Proposals for Evaluation') @break
        @case('forApproval') @section('title', 'Proposals for Approval') @break
        @case('ratedProposal') @section('title', 'Proposals in Research Colloquium') @break
        @case('returnedProposals') @section('title', 'Returned Proposals') @break
        @case('reconsidered') @section('title', 'Reconsidered Proposals') @break
        @default @section('title', 'TUP-Saliksik')
    @endswitch
@endif

@section('content')
@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Route;
    $user = Auth::user();
    $role = $user->user_role;
    $backRoute = url()->previous();
    $backLabel = 'Previous Page'; 
    $roleMap = [
        'admin' => ['route' => 'urds-dashboard', 'label' => 'Dashboard'],
        'coordinator' => ['route' => 'coordinator-dashboard', 'label' => 'Dashboard'],
        'faculty' => ['route' => 'proposal-tab', 'label' => 'Proposal'],
    ];
    if (isset($roleMap[$role]) && Route::has($roleMap[$role]['route'])) {
        $backRoute = route($roleMap[$role]['route']);
        $backLabel = $roleMap[$role]['label'];
    }
@endphp

<x-flash-message key="success" :show-errors="true" />
<x-back-button :href="$backRoute"/>

<div class="card border-danger d-flex justify-content-center align-items-center" style="min-height: 300px;">
    <div class="card-header bg-danger text-white">
        @if(!empty($view))
            @switch($view)
                @case('allSubmissions') <h3 class="pending-text">All Submissions</h3> @break
                @case('forRevision') <h3 class="pending-text">For Revision</h3> @break
                @case('reconsidered') <h3 class="pending-text">Reconsidered Proposals</h3> @break
                @case('drafts') <h3 class="pending-text">Draft Proposals</h3> @break
                @case('forEvaluation') <h3 class="pending-text">Proposals for Evaluation</h3> @break
                @case('forApproval') <h3 class="pending-text">Proposals for Approval</h3> @break
                @case('ratedProposal') <h3 class="pending-text">Proposals in Research Colloquium</h3> @break
                @case('returnedProposals') <h3 class="pending-text">Returned Proposals</h3> @break
            @endswitch
        @endif
    </div>

    @if($proposals->isNotEmpty())
        <div class="search-dropdown-logged mb-3">
            <input type="search" id="search-bar-logged" placeholder="Search proposals by title or keyword">
            <i class="bi-search"></i>
            
            <select id="filter-area">
                <option value="" selected>All Thematic Areas</option>
                @foreach($proposals->pluck('thematic_area.area')->unique() as $area)
                    @if($area)
                        <option value="{{ $area }}">{{ $area }}</option>
                    @endif
                @endforeach
            </select>

            <select id="filter-year" class="ml-2">
            <option value="" selected>Filter by Year</option>
            @php $years = $proposals->map(function ($proposal) {
                    if ($proposal->date_submitted) {
                        return $proposal->date_submitted;
                    } 
                    return $proposal->created_at; 
                })
                ->filter()
                ->map(function ($dateString) {
                    return \Carbon\Carbon::parse($dateString)->format('Y');
                })
                ->unique()
                ->sortDesc(); 
            @endphp
            @foreach($years as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
        </div>

        <div class="card-body text-center table-responsive">
            <table border="1" cellpadding="8" class="w-full border-collapse">
                <thead>
                    <tr>
                        <th>Reference No.</th>
                        <th>Title</th>
                        <th>Proponent/s</th>
                        <th>Thematic Area</th>
                        <th>Status</th>
                        @if($view !== 'drafts')
                            <th>Date Submitted</th>
                        @else
                            <th>Date Created</th>
                        @endif
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="table-body" data-paginate="true" data-rows-per-page="5">
                @foreach ($proposals as $proposal)
                    @php $thematic = strtolower($proposal->thematic_area?->area ?? ''); @endphp
                    {{-- ADDED data-thematic attribute here --}}
                    <tr data-thematic="{{ $thematic }}"
                    data-year="{{ $proposal->date_submitted ? \Carbon\Carbon::parse($proposal->date_submitted)->format('Y') : $proposal->created_at->format('Y') }}">
                        <td> RP-{{ str_pad($proposal->id, 5, '0', STR_PAD_LEFT) }}-{{ $proposal->created_at->format('y') }} </td>
                        <td>{{ $proposal->title }}</td>
                        <td>
                            @forelse ($proposal->proponents as $proponent)
                                {{ $proponent->name }}{{ !$loop->last ? ', ' : '' }}
                            @empty
                                N/A
                            @endforelse
                        </td>
                        <td>{{ $proposal->thematic_area?->area ?? 'N/A' }}</td>
                        <td>{{ $proposal->proposal_status->status_name }}</td>
                        <td>{{ $proposal->date_submitted ?? $proposal->created_at->format('Y-m-d') }}</td>
                        <td>
                             @if (auth()->user()->user_role === 'faculty' && $proposal->proposal_status_id === 2)
                                <div style="display: flex; flex-direction: row; gap: 10px;">
                                    <button class="btn btn-warning text-white px-4 rounded-pill delete-draft-btn" data-id="{{ $proposal->slug }}">Delete</button>
                                    
                                    <form id="delete-form-{{ $proposal->slug }}" action="{{ route('delete.draft', $proposal->slug) }}" method="GET" style="display:none;"></form>
                                    
                                    <a href="{{ route('edit.draft', $proposal->slug) }}" class="btn btn-warning text-white px-4 rounded-pill" id="edit-button-list-proposal">Edit</a>
                                </div>
                            @elseif (auth()->user()->user_role === 'faculty' && in_array($proposal->proposal_status_id, [3,4,5,6,7,8,10]))
                                <a href="{{ route('faculty.view.a.proposal', $proposal) }}" class="btn btn-warning text-white px-4 rounded-pill">View</a>
                            @elseif (auth()->user()->user_role === 'coordinator' && in_array($proposal->proposal_status_id, [4,5,9]))
                                <a href="{{ route('coordinator.view.a.proposal', $proposal) }}" class="btn btn-warning text-white px-4 rounded-pill">View</a>
                            @elseif (auth()->user()->user_role === 'admin' && in_array($proposal->proposal_status_id, [6, 7, 8]))
                                <a href="{{ route('urds.view.a.proposal', $proposal) }}" class="btn btn-warning text-white px-4 rounded-pill">View</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @else
        <br><br><h3 class="proposal-banner-h3">No Proposals Yet.</h3>
    @endif
    
    @include('components.pagination', ['id' => 'pagination'])
</div>
@endsection