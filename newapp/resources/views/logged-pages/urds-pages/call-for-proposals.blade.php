@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

{{-- This single line will handle session('success') AND validation errors ($errors->any()) --}}
<x-flash-message key="success" :show-errors="true" />

<x-back-button :href="route('urds-dashboard')"/>
<div class="container" id="call-for-proposal-container">    
    <div class="header-row">
        <h1>Call for Proposals</h1>
        <button type="button" class="update-call-button" id="call-for-proposal-update-btn"
                onclick="window.location.href='{{ route('edit.call.for.proposals', $callForProposal->id) }}'">
            Update Call for Proposals
        </button>
        <button type="button" class="update-call-button" id="call-for-proposal-update-btn"
                onclick="window.location.href='{{ route('update.thematic.area') }}'">
            Update Thematic Area
        </button>
    </div>
    <h2>{{ $callForProposal->title }}</h2>
    <p><strong>Start Date:</strong> {{ $callForProposal->start_date }}</p>
    <p><strong>Deadline:</strong> {{ $callForProposal->deadline }}</p>
    <p><strong>Thematic Areas:</strong></p>
        @foreach ($thematicAreas as $index => $area)
            <p style="text-indent: 30px;">{{ $index+1 }}. {{ $area->area }}<br></p>
        @endforeach

    <h3 class="proposal-banner-h3"><br>Call for Proposal Banner</h3>
    <div class="image-container">
        @foreach($announcementImages as $image)
        <div class="announcement-images">
            <div class="announcement-image">
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Announcement Image">
            </div>
            <p class="announcement-link">
                <strong>Link:</strong> 
                <a href="{{ $image->link ?? '#' }}" target="_blank">{{ $image->link ?? 'N/A' }}</a>
            </p>
        </div>
        @endforeach
    </div>
</div>
@endsection