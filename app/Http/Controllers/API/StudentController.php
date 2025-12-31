<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    public function myCourses()
    {
        $user = auth()->user();

        return $user->coursesEnrolled()
            ->with(['instructor','category'])
            ->get();
    }

    public function students($course_id)
    {
        $course = \App\Models\Course::with('students')->findOrFail($course_id);
        return $course->students;
    }
}
