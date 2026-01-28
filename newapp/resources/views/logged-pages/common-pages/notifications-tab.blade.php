@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

{{-- This single line will handle session('success') AND validation errors ($errors->any()) --}}
<x-flash-message key="success" :show-errors="true" />

<div class="container py-4" id="notifications-container"> 
    <form action="{{ route('notifications.delete-all') }}" method="POST" class="delete-form">
        @csrf
        @method('DELETE')
        <button type="button" id="delete-all-btn" class="delete-btn">Delete All Notifications</button>
    </form>

    <h3 class="mb-3">All Notifications</h3>

    @if($notifications->isEmpty())
        <p class="text-center">No notifications yet 🎉</p>
    @else
        <div class="list-group mt-3">
            @foreach($notifications as $note)
                <div class="list-group-item notification-item {{ $note->read_at ? '' : 'unread' }}">
                    <h5>{{ $note->title }}</h5>
                     {{-- Render content as HTML --}}
                    <p>{!! $note->content !!}</p>

                    {{-- Render clickable link if available --}}
                    {{--  Use custom link label from DB or fallback --}}
                    @if(!empty($note->link))
                        <p class="mt-2">
                            <a href="{{ $note->link }}" class="notif-link" target="_blank">
                                {{ $note->link_label ?? 'Click here to view' }}
                            </a>
                        </p>
                    @endif
                    <small class="text-muted">{{ $note->datetime->diffForHumans() }}</small>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
