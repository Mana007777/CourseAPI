<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class StudentsNotificationController extends Controller
{
    // GET /api/student/notifications
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->orderByDesc('created_at')
            ->get();

        return response()->json($notifications);
    }

    // POST /api/student/notifications/{notification}/read
    public function markAsRead(Notification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->update(['read_at' => now()]);

        return response()->json(['status' => 'ok']);
    }
}

