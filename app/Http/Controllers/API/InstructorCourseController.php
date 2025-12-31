<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course;

class InstructorCourseController extends Controller
{
    public function store()
    {
        $data = request()->validate([
            'title' => 'required',
            'description' => 'nullable',
            'material_link' => 'nullable',
            'max_students' => 'required|integer',
            'category_id' => 'required',
        ]);

        $data['instructor_id'] = auth()->id();
        $data['approval_status'] = 'pending';

        return Course::create($data);
    }
}
