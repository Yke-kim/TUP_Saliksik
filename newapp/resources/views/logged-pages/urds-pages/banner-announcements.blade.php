@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

{{-- This single line will handle session('success') AND validation errors ($errors->any()) --}}
<x-flash-message key="success" :show-errors="true" />

<x-back-button :href="route('urds-dashboard')"/>

<div class="container" id="banner-announcement-container">
    <div class="header-row" style="margin-bottom: 20px; margin-top: 20px;">
        <h1 class="banner-announcement-title">Banner Announcements for {{ $campus->campus_name }}</h1>
        <button 
            type="button" 
            class="update-call-button"
            id="call-for-proposal-update-btn"
            onclick="window.location.href='{{ route('upload.banner.announcements') }}'">
            Add Banner Announcements
        </button>
    </div>
    
    <div class="image-container">
        @foreach($announcementImages as $image)
        <div class="announcement-images">        
            <div>
                <div class="announcement-image">
                    <img src="{{ asset('storage/'. $image->image_path) }}" alt="Announcement Image">
                </div>
                <p>
                    <strong>Link:</strong> 
                    <a href="{{ $image->link ?? '#' }}" target="_blank" rel="noopener noreferrer">
                        {{ $image->link ?? 'N/A' }}
                    </a>
                </p>
            </div>    
            <form action="{{ route('announcement.image.delete', $image->id) }}" method="POST" class="delete-form">
                @csrf
                @method('DELETE')        
                <button type="button" class="delete-btn">
                    🗑 Delete
                </button>
            </form>
        </div>
        @endforeach
    </div>
</div>

@endsection

