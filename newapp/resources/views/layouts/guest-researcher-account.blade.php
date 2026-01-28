@extends('layouts.app')

@section('title', 'Researcher Account')

@section('content')

<x-back-button :href="route('researchers.index')"/>

    {{-- Profile Overview --}}
    <div id="profile-overview" class="guest-researcher-card">
        <h3 class="card-title">Profile</h3>
        
        <div class="profile-section">
            <div class="profile-pic-wrapper">
                @if($user->profile_photo)
                    <img id="profile-preview" 
                        src="{{ asset('storage/' . $user->profile_photo) }}" 
                        alt="Profile Picture" class="profile-pic">
                @else
                    <i class="bi bi-person-circle profile-placeholder"></i>
                    <img id="profile-preview" src="" class="profile-pic" style="display: none;">
                @endif
            </div>
            <div class="profile-info">
                <p class="full-name-profile">{{ $user->first_name }} {{ $user->middle_name }} {{ $user->last_name }} {{ $user->suffix }}   
                {!! $user->is_user_verified ? '<i class="bi bi-patch-check-fill text-success"></i>' : '<p class="pending-verification">Pending Verification</p>' !!}</p>
                <p>{{ $user->campus->campus_name ?? " " }} · {{ $user->college->college_name ?? " " }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title mb-3">{{ $user->first_name }}'s Research</h3>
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
                </div>   
            </div>
        </form>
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

@endsection