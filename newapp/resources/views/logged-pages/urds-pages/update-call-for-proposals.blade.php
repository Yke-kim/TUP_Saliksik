@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')

<div class="container" id="create-banner-container">
    <form action="{{ route('update.call.for.proposals', $callForProposal->id) }}" method="POST" class="proposal-form" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <h1 class="banner-text">Call for Proposals</h1>
        <div class="proposal-box-update-call-to-proposals">
            <p class="call-for-proposal-p" id="call-for-proposal-p">Title:</p>
            <input type="text" name="title" id="call-for-proposal-title" value="{{ old('title', $callForProposal->title ?? '') }}" placeholder="Enter title here" required>
        <div class="proposal-dates-row">
            <div class="proposal-box-update-call-to-proposals">
                <p class="call-for-proposal-p">Start Date:</p>
                <input type="date" name="start_date" id="call-for-proposal-start_date" value="{{ old('start_date', $callForProposal->start_date ?? '') }}" required>
            </div>
            <div class="proposal-box-update-call-to-proposals" id="deadline-date">
                <p class="call-for-proposal-p">Deadline:</p>
                <input type="date" name="deadline" id="call-for-proposal-deadline" value="{{ old('deadline', $callForProposal->deadline ?? '') }}" required>
            </div>
        </div>
        <div class="announcement-upload-row">
            <p class="call-for-proposal-p" id="call-for-proposal-p">Announcement Images:</p>
            <div id="announcement-images-input-call-for-proposal">
                <input type="file" name="announcement_images[]" id="announcement_images" accept=".jpeg,.png,.jpg,.zsvg" required>
            </div>
        </div>

        <!-- Preview Container -->
        <div id="preview-container" style="margin-top: 10px; align-items: center; display: flex; flex-direction: column; gap: 10px; object-fit:scale-down;">
            <!-- Thumbnails will be inserted here -->
        </div>

        <div class="button-row">
            <button 
                type="button" 
                class="cancel-button" 
                onclick="window.location.href='{{ route('call.for.proposals') }}'">
                Cancel
            </button>
            <button type="submit" class="update-call-button">UPDATE</button>
        </div>
    </form>
</div>

@endsection