@props(['notifications'])

<div id="notification-popup" class="notification-popup">
    <div class="notification-header">
        <strong>Notifications</strong>
        <button id="close-popup" class="close-btn">&times;</button>
    </div>

    <ul id="notif-list" class="notification-list">
        @if($notifications && $notifications->count())
            @foreach($notifications as $note)
                <li class="notification-item {{ $note->is_read ? 'read' : 'unread' }}" data-id="{{ $note->id }}">
                    <div class="notification-title">
                        <strong>{{ $note->title }}</strong>
                    </div>

                    <div class="notification-content" style="display:none;">
                        {{-- Render HTML content (for clickable links) --}}
                        {!! $note->content !!}

                        {{-- Optional: fallback if no link field exists --}}
                        @if(isset($note->link) && $note->link)
                            <div class="mt-2">
                                <a href="{{ $note->link }}" class="notif-link">
                                    {{ $note->link_label ?? 'Click here to view' }}
                                </a>
                            </div>
                        @endif

                        <div class="notification-meta mt-2">
                            <small>
                                {{ $note->datetime ? $note->datetime->diffForHumans() : $note->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </li>
            @endforeach
        @else
            <li class="text-center py-2 text-muted">No new notifications 🎉</li>
        @endif
    </ul>

    <div class="notification-footer">
        <a href="{{ route('notifications-tab') }}">View all</a>
    </div>
</div>
