<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Notification;


class NotificationController extends Controller
{
    /* Show all notifications (Notifications tab) */
    public function index()
    {
        $user = Auth::user();

        $notifications = Notification::where('receiver_id', $user->id)
            ->orderBy('datetime', 'desc')
            ->get();

        return view('logged-pages.common-pages.notifications-tab', compact('notifications'));
    }

    /* Fetch latest 10 notifications for AJAX (navbar dropdown) */
    public function fetch()
    {
        $notifications = Notification::where('receiver_id', Auth::id())
            ->where('is_read', false) //  fetch only unread
            ->orderBy('datetime', 'desc')
            ->take(10)
            ->get(['id','title','content','link','link_label','is_read','datetime']);

        return response()->json($notifications);
    }

    //  Return count of unread notifications
    public function count()
    {
        $count = Notification::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    // Mark all unread notifications as read
    public function markAsRead()
    {
        $updated = Notification::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'updated' => $updated
        ]);
    }

    // Mark a specific notification as read
    public function markAsReadOne($id)
    {
        $notification = Notification::where('receiver_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }

        if (!$notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        return response()->json([
            'success' => true,
            'notification_id' => $notification->id
        ]);
    }
    // Delete ALL notifications for the logged-in user
    public function deleteAll()
    {
        $deleted = Notification::where('receiver_id', Auth::id())->get();
        foreach ($deleted as $notification) {
            $notification->delete();
        }

        return redirect()->route('notifications-tab')->with('success', 'All notifications have been deleted successfully.');
    }

    // Send a notification to a specific user
    public function send(int $receiver_id, string $title, string $content)
    {
        $notification = Notification::create([
            'title' => $title,
            'sender_id' => Auth::id(),
            'receiver_id' => $receiver_id,
            'content' => $content,
            'datetime' => now(),
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'notification_id' => $notification->id
        ]);
    }
}
