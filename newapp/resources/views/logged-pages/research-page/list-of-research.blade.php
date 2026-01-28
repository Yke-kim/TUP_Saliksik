@extends('layouts.app')

@section('title', 'Research')

@section('content')

<x-flash-message key="success" :show-errors="true" />
@php
    $activeFilter = request()->query('filter', 'all'); // Default to 'all'
@endphp


{{--  Filter Buttons --}}
<div class="research-filter-container">
    <button id="all-research" 
            class="research-filter-button {{ $activeFilter === 'all' ? 'status-active' : '' }}">
        All Research
    </button>
    
    <button id="ongoing-research" 
            class="research-filter-button {{ $activeFilter === 'ongoing' ? 'status-active' : '' }}">
        Ongoing Research
    </button>
    
    <button id="ongoing-research-update" 
            class="research-filter-button {{ $activeFilter === 'ongoing-update' ? 'status-active' : '' }}">
        Ongoing Research with Update
    </button>
    
    <button id="completed-research" 
            class="research-filter-button {{ $activeFilter === 'completed' ? 'status-active' : '' }}">
        Completed Research
    </button>
</div>

<div class="card border-danger d-flex justify-content-center align-items-center" style="min-height: 300px;">
    <div class="card-header bg-danger text-white">
        <h2 class="pending-text" id="research-title">Research</h2>
    </div>

    <div class="search-dropdown-logged mb-3">
        <input type="search" id="search-bar-logged" placeholder="Search proposals by title or keyword">
        <i class="bi-search"></i>
        
        <select id="filter-area" class="ml-2">
            <option value="" selected>All Thematic Areas</option>
            @foreach($researches->pluck('thematic_area.area')->unique() as $area)
                @if($area)
                    <option value="{{ $area }}">{{ $area }}</option>
                @endif
            @endforeach
        </select>

        <select id="filter-year" class="ml-2">
            <option value="" selected>Filter by Year</option>
            @php $years = $researches
                ->pluck('date_started')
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

    @php
        $user = Auth::user();
    @endphp

    <div class="card-body text-center table-responsive">
        <table border="1" cellpadding="8" class="w-full border-collapse">
            <thead>
                <tr>
                    <th>Reference No</th>
                    <th>Title</th>
                    <th>Proponent/s</th>
                    <th>Thematic Area</th>
                    <th>Status</th>
                    <th>Date Started</th>
                    <th>Date Completed</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="table-body" data-rows-per-page="5">
            @foreach ($researches as $research)
                @php
                    $status = strtolower($research->proposal_status->status_name ?? '');
                    $thematic = strtolower($research->thematic_area?->area ?? '');
                    // Normalize specific strings for data attributes to ensure JS matches correctly
                @endphp
                <tr data-research-status="{{ $status }}" data-thematic="{{ $thematic }}"
                    data-year="{{ $research->date_started ? \Carbon\Carbon::parse($research->date_started)->format('Y') : '' }}">
                    <td> RP-{{ str_pad($research->id, 5, '0', STR_PAD_LEFT) }}-{{ $research->created_at->format('y') }} </td>
                    <td>{{ $research->title }}</td>
                    <td>
                        @forelse ($research->proponents as $proponent)
                                {{ $proponent->name }}{{ !$loop->last ? ', ' : '' }}
                            @empty
                                N/A
                            @endforelse
                    </td>
                    <td>{{ $research->thematic_area?->area ?? 'N/A' }}</td>
                    <td>{{ $research->proposal_status->status_name }}</td>
                    <td>{{ $research->date_started ?? 'N/A'}}</td>
                    <td>{{ $research->date_completed ?? 'N/A'}}</td>
                    <td>
                        @if ($user->user_role === 'faculty' && in_array($research->proposal_status_id, [11,12,13,14,15]))
                            <a href="{{ route('faculty.view.research', $research) }}" class="btn btn-warning text-white px-4 rounded-pill">View</a>
                        @elseif ($user->user_role === 'coordinator' && in_array($research->proposal_status_id, [11,13,15]))
                            <a href="{{ route('coordinator.view.research', $research) }}" class="btn btn-warning text-white px-4 rounded-pill">View</a>
                        @elseif ($user->user_role === 'admin' && in_array($research->proposal_status_id, [11,14,15]))
                            <a href="{{ route('urds.view.research', $research) }}" class="btn btn-warning text-white px-4 rounded-pill">View</a>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="pagination" id="pagination"></div>
</div>
@endsection