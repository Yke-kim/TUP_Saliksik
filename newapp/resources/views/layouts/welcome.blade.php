@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

    {{-- Banner --}}
    @if ($announcementImages->isNotEmpty())
        @include('components.call-for-proposal-banner', ['announcementImages' => $announcementImages])
    @endif

    <div class="search-dropdown-container" id="unlogged-search">
        <input type="search" id="search-bar" placeholder="Search topics or keywords here">
    </div> 

    <div class="box-container">
        <a href="{{ route('researchers.index') }}" class="box-item">
            <i class="bi bi-person"></i><div class="box-item-text">Researchers</div>
        </a>
        <a href="{{ route('research.ongoing') }}" class="box-item">
            <i class="bi bi-clipboard2"></i><div class="box-item-text">Ongoing Research</div>
        </a>
        <a href="{{ route('research.completed') }}" class="box-item">
            <i class="bi bi-book"></i><div class="box-item-text">Completed Research</div>
        </a>
    </div>

    <div class="research-box-container">
        <div class="heading">Recently Completed Studies</div>
        
        @forelse ($recentlyCompleted as $research)
        
            <a href="{{ route('public.view.research', $research) }}?source=home">
                <div class="entry">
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
                        <strong>Campus:</strong> 
                        {{ $research->user->campus->campus_name ?? 'N/A' }}
                    </p>
                </div>
            </a>
        @empty
            <div class="entry"><p class="text-muted">No recently completed studies found.</p></div>
        @endforelse
    </div>

@endsection
