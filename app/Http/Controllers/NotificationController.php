<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->appNotifications()->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(Notification $notification)
    {
        // Ownership check: a user may only mark their own notifications —
        // this isn't a role/permission concern, it's per-record ownership,
        // the same pattern used by attendances.my elsewhere in this app.
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->update(['is_read' => true]);

        return back();
    }

    public function markAllRead()
    {
        auth()->user()->appNotifications()->where('is_read', false)->update(['is_read' => true]);

        return back();
    }
}
