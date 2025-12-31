<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Marks;

class MarkController extends Controller
{
    public function store()
    {
        $data = request()->validate([
            'course_id' => 'required',
            'student_id' => 'required',
            'day_number' => 'required|integer',
            'mark' => 'required|integer'
        ]);

        return Marks::create($data);
    }

    public function courseMarks($course_id)
    {
        return Marks::where('course_id', $course_id)->get();
    }
}
