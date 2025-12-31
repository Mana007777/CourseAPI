<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class InstructorNotification extends Controller
{
    public function index()
    {
        return Notification::where('user_id', auth()->id())->get();
    }

    public function markRead($id)
    {
        $notif = Notification::findOrFail($id);
        $notif->update(['read_at' => now()]);

        return $notif;
    }
}
