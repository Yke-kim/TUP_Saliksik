@extends('layouts.app')

@section('title', $title ?? 'Research List')

@section('content')

<x-back-button :href="route('home')"/>

<div class="card border-danger shadow-sm" style="min-height: 300px;">
    <div class="card-header bg-danger text-white">
        <h2 class="mb-0" id="research-title">{{ $title ?? 'Research' }}</h2>
    </div>

    {{-- SEARCH + FILTER --}}
    <form action="{{ url()->current() }}" method="GET" class="guest-search-bar-and-filter-form mb-3">
        <div id ="landingsearch" class="search-dropdown-logged"> 

            {{-- Search Bar --}}
            <div class="un1-search-bar"> 
                <input type="search" id="search-bar-guest" name="search" 
                    placeholder="Search topics or keywords here" 
                    value="{{ request('search') }}"
                    >
                
                <button type="submit"> 
                    <i class="bi-search"></i>
                </button>
             
            
                {{-- Filter by Area --}}
                <select id="filter-area1" name="area" class="form-select" onchange="this.form.submit()">
                    <option value="" selected>All Thematic Areas</option>
                    @foreach($allAreas as $area)
                        <option value="{{ $area }}" {{ request('area') == $area ? 'selected' : '' }}>
                            {{ $area }}
                        </option>
                    @endforeach
                </select>
             </div>   
        </div>
    </form>

    <div>
        @if ($researches->isEmpty())
            <p class="text-muted">No research studies found.</p>
        @else
            @foreach ($researches as $research)
                <a href="{{ route('public.view.research', [
                                'researchSlug' => $research, 
                                'source' => $source,
                                'search' => $searchTerm ?? null
                                ]) }}">
                    <div class="research-list">
                        <p>
                            <strong>Title:</strong> {{ $research->title }}
                        </p>
                        @php
                            $proponentsCount = $research->proponents->count();
                            $proponentsLabel = $proponentsCount === 1 ? 'Proponent' : 'Proponents';
                        @endphp
                        <p>
                            <strong>{{ $proponentsLabel }}:</strong> 
                            @forelse ($research->proponents as $proponent)
                                {{ $proponent->name }}{{ !$loop->last ? '; ' : '' }}
                            @empty
                                N/A
                            @endforelse
                        </p>
                        <p>
                            <strong>Thematic Area:</strong> 
                            {{ $research->thematic_area->area ?? 'N/A' }}
                        </p>
                        <p>
                            <strong>Campus:</strong> 
                            {{ $research->user->campus->campus_name ?? 'N/A' }}
                        </p>
                        <p>
                            <strong>Status:</strong> 
                            @if(in_array($research->proposal_status_id, [11,12,13,14]))
                                Ongoing
                            @else
                                {{ $research->proposal_status->status_name ?? 'N/A' }}
                            @endif
                        </p>
                    </div>
                </a>
            @endforeach

            {{-- PAGINATION --}}
            <div class="guest-pagination">
                {{--{{ $researches->links('pagination::bootstrap-4') }} --}}
                {{ $researches->links() }}
            </div>
        @endif
    </div>
</div>
@endsection