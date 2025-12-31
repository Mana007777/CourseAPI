<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course;

class StudentsCourseController extends Controller
{
    // GET /api/student/courses
    public function index()
    {
        $user = auth()->user();

        $courses = $user->coursesEnrolled()
            ->with(['instructor','category'])
            ->orderBy('title')
            ->get();

        return response()->json($courses);
    }

    // GET /api/student/courses/online
    public function online()
    {
        $user = auth()->user();

        $courses = $user->coursesEnrolled()
            ->where('type', 'online')
            ->with(['instructor','category'])
            ->get();

        return response()->json($courses);
    }

    // GET /api/student/courses/on-site
    public function onSite()
    {
        $user = auth()->user();

        $courses = $user->coursesEnrolled()
            ->where('type', 'onsite') // your migration uses 'onsite'
            ->with(['instructor','category'])
            ->get();

        return response()->json($courses);
    }

    // GET /api/student/courses/{course}
    public function show(Course $course)
    {
        // make sure this student is enrolled
        $course->load(['lessons','instructor','category']);

        $enrollment = $course->enrollments()
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return response()->json([
            'course'     => $course,
            'enrollment' => $enrollment,
        ]);
    }
}

