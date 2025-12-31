<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

class DahboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return response()->json([
            'student' => $user,
            'stats' => [
                'enrolled_courses'  => $user->enrollments()->count(),
                'completed_courses' => $user->enrollments()->whereNotNull('completed_at')->count(),
                'certificates'      => method_exists($user, 'certificates')
                                        ? $user->certificates()->count()
                                        : 0,
                'unread_notifications' => $user->notifications()->whereNull('read_at')->count(),
            ],
        ]);
    }
}
