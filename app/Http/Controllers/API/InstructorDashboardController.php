<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\DB;

class InstructorDashboardController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        $students = $courses->flatMap(function ($course) {
            return $course->students;
        })->unique();
        $notifyCount = DB::table('notifications')
            ->where('user_id', auth()->id())
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'courses' => $courses,
            'students' => $students,
            'notifyCount' => $notifyCount,
        ]);
    }
}
