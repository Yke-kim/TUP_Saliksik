@extends('layouts.app')

@section('title', 'View Research')

@section('content')

@php
    // 1. Get query parameters safely.
    // 'source' should be 'home', 'ongoing', or 'completed'.
    $source = request()->query('source');
    $searchQuery = request()->query('search'); 

    // 2. Default route and label
    $backRoute = route('home');
    $backLabel = 'Home';

    // 3. Determine back route based on highest priority (Search)
    if ($searchQuery) {
        // Highest priority: Redirect back to the search results page.
        $backRoute = route('research.all', ['search' => $searchQuery]);
        $backLabel = 'Search Results';
    } 
    
    // 4. Second Priority: Specific Ongoing/Completed List (Only if not a search result)
    // We determine the intended list based on the source parameter passed from the Quick Access links.
    elseif ($source === 'ongoing') {
        $backRoute = route('research.ongoing');
        $backLabel = 'Ongoing Research';
    } elseif ($source === 'completed') {
        $backRoute = route('research.completed');
        $backLabel = 'Completed Research';
    } elseif ($source === 'researcher') {
        $backRoute = route('researcher.account.view', $research->user->slug);
        $backLabel = 'Researcher';
    }

    // If $source is 'home' (or null), we stick with the default 'Back to Home'.
@endphp

<x-back-button :href="$backRoute"/>

<div class="container">
    <h2 class="mb-3">{{ $research->title }}</h2>
    
        <p><strong>Submitted by:</strong> <a href="{{ route('researcher.account.view', $research->user->slug) }}" class="clickable-link"> {{ $research->user->first_name }} {{ $research->user->middle_name }} {{ $research->user->last_name }} </a></p>
        <p><strong>Campus:</strong> {{ $research->user->campus->campus_name ?? 'N/A' }}</p>
        <p><strong>Status:</strong> 
            @if(in_array($research->proposal_status_id, [11,12,13,14]))
                Ongoing
            @else
                {{ $research->proposal_status->status_name ?? 'N/A' }}
            @endif
        </p>
        <p><strong>Date Started:</strong> {{ $research->date_started }}</p>
        @if($research->proposal_status_id === 15)
            <p><strong>Date Completed:</strong> {{ $research->date_completed }}</p>
        @endif
        <p><strong>Thematic Area:</strong> {{ $research->thematic_area->area }}</p>
        <hr>
        <p><strong>Description:</strong></p>
        <p>{{ $research->description }}</p>

    <h4>Proponent(s)</h4>
    @if ($research->proponents->isNotEmpty())
        <ul class="proponents-list">
            @foreach ($research->proponents as $proponent)
                <li>
                    {{ $proponent->name }}
                    ({{ $proponent->category->category ?? 'No Category' }})
                </li>
            @endforeach
        </ul>
    @else
        <p>No proponents listed.</p>
    @endif
         
</div>
@endsection