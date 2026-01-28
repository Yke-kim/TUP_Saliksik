@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

<div class="wrapper-proposal-submission" id="create-banner-container">
    <form action="{{ route('store.banner.announcements') }}" method="POST" class="proposal-form" enctype="multipart/form-data">
        @csrf
        <h1 class="banner-text">Create New Banner Announcement</h1>
        <div class="announcement-upload-row">
            <p class="call-for-proposal-p" id="call-for-proposal-p">Announcement Images:</p>
            <div id="banner-announcement-images-input" class="banner-announcement-input">
                <input type="file" name="announcementImage" id="announcementImage" accept=".jpeg,.png,.jpg,.svg" required>
            </div>
        </div>

        <!-- Preview -->
        <div style="margin-top: 10px;">
            <img id="preview" src="#" alt="" style="width: 80%; object-fit:scale-down;"/>
        </div>

        <div class="proposal-box-update-call-to-proposals" id="deadline-date">
            <p class="call-for-proposal-p" id="image-link-p">Image Link (Optional):</p>
            <input type="text" name="link" id="link" placeholder="Enter link here">
        </div>
        <div class="button-row">
            <button 
                type="button" 
                class="cancel-button" 
                onclick="window.location.href='{{ route('banner.announcements') }}'">
                Cancel
            </button>
            <button type="submit" class="update-call-button">Upload</button>
        </div>
    </form>
</div>

@endsection