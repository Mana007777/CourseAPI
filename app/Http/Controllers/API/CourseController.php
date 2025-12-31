<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    // GET /api/courses
    public function index(Request $request)
    {
        $query = Course::with(['instructor', 'category']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $courses = $query->paginate(12);

        return response()->json($courses);
    }

    // GET /api/courses/{id}
    public function show($id)
    {
        $course = Course::with(['instructor', 'category'])->find($id);

        if (!$course) {
            return response()->json(['message' => 'Course not found'], 404);
        }

        return response()->json($course);
    }

    // POST /api/courses
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'instructor_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'type' => ['required', Rule::in(['online', 'onsite'])],
            'location' => 'nullable|string',
            'duration_minutes' => 'nullable|integer',
            'students_count' => 'nullable|integer',
            'video_count' => 'nullable|integer',
            'description' => 'nullable|string',
            'status' => 'nullable|string'
        ]);

        $course = Course::create($data);

        return response()->json($course, 201);
    }

    // PUT/PATCH /api/courses/{id}
    public function update(Request $request, $id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response()->json(['message' => 'Course not found'], 404);
        }

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'instructor_id' => 'sometimes|required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'type' => ['nullable', Rule::in(['online', 'onsite'])],
            'location' => 'nullable|string',
            'duration_minutes' => 'nullable|integer',
            'students_count' => 'nullable|integer',
            'video_count' => 'nullable|integer',
            'description' => 'nullable|string',
            'status' => 'nullable|string'
        ]);

        $course->update($data);

        return response()->json($course);
    }

    // DELETE /api/courses/{id}
    public function destroy($id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response()->json(['message' => 'Course not found'], 404);
        }

        $course->delete();

        return response()->json(['message' => 'Course deleted successfully']);
    }

   public function approve(Course $course)
{
    $course->approval_status = 'accepted'; 
    $course->save();

    return response()->json([
        'message' => 'Course approved successfully',
        'course' => $course
    ]);
}

public function reject(Course $course)
{
    $course->approval_status = 'rejected';
    $course->save();

    return response()->json([
        'message' => 'Course rejected successfully',
        'course' => $course
    ]);
}


}
