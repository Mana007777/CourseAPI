<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Attendances;

class AttendanceController extends Controller
{
    public function store()
    {
        $data = request()->validate([
            'course_id' => 'required',
            'student_id' => 'required',
            'date' => 'required|date',
            'status' => 'required|boolean'
        ]);

        return Attendances::create($data);
    }

    public function courseAttendance($course_id)
    {
        return Attendances::where('course_id', $course_id)->get();
    }
}
