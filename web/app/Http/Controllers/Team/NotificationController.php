<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display recent notifications for the authenticated user.
     * REFACTORED & OPTIMIZED
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get unread notifications, ordered by most recent
        $notifications = $user->notifications()
            ->latest()
            ->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($notifications);
        }

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Show a specific notification
     */
    public function show(Request $request, $id)
    {
        $notification = Notification::findOrFail($id);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'notification' => $notification,
            ]);
        }

        return view('notifications.show', compact('notification'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(Request $request)
    {
        $notificationId = $request->input('notification_id');
        $notification = Notification::findOrFail($notificationId);
        
        // Check if user owns this notification
        if ($notification->user_id !== Auth::user()->user_id) {
            abort(403, 'Unauthorized');
        }
        
        $notification->markAsRead();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Notification marked as read.']);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all unread notifications as read.
     */
    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', Auth::user()->user_id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'All notifications marked as read.']);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Get the count of unread notifications.
     */
    public function unreadCount(Request $request)
    {
        $count = Auth::user()->unreadNotifications()->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Delete a specific notification.
     */
    public function destroy(Request $request, Notification $notification)
    {
        $this->authorize('delete', $notification); // Policy check
        $notification->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Notification deleted.']);
        }

        return back()->with('success', 'Notification deleted.');
    }
}
