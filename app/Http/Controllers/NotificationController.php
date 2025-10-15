<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    /**
     * Display member notifications
     */
    public function index()
    {
        $notifications = auth()->user()->notifications()
            ->with('borrowing.book')
            ->paginate(20);
        
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())
            ->findOrFail($id);
        
        $notification->markAsRead();
        
        // Redirect to borrowing if exists
        if ($notification->borrowing_id) {
            return redirect()->route('user.borrowings')->with('success', 'Notification marked as read.');
        }
        
        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        auth()->user()->notifications()
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        
        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Get unread count (for AJAX)
     */
    public function unreadCount()
    {
        return response()->json([
            'count' => auth()->user()->unreadNotificationsCount()
        ]);
    }
}
