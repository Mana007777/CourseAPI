<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Controller;

class InstructorController extends Controller
{
    // GET /api/admin/instructors
    public function index(Request $request)
    {
        $q = User::where('role', 'instructor');

        // optional search by name or email
        if ($request->filled('search')) {
            $q->where(function($query) use ($request) {
                $query->where('name', 'like', "%{$request->search}%")
                      ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        // optional per_page query for pagination
        $perPage = $request->query('per_page', 12);
        $instructors = $q->get();

        return response()->json($instructors);
    }

    // GET /api/admin/instructors/{id}
    public function show($id)
    {
        $instructor = User::where('id', $id)
                          ->where('role', 'instructor')
                          ->first();

        if (!$instructor) {
            return response()->json(['message' => 'Instructor not found'], 404);
        }

        return response()->json($instructor);
    }

    // POST /api/admin/instructors
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'join_date' => 'nullable|date',
            'field' => 'nullable|string',
            'password' => 'required|string|min:6'
        ]);

        $data['password'] = bcrypt($data['password']);
        $data['role'] = 'instructor';

        $user = User::create($data);
        return response()->json($user, 201);
    }

    // PUT/PATCH /api/admin/instructors/{id}
    public function update(Request $request, $id)
    {
        $instructor = User::where('id', $id)
                          ->where('role', 'instructor')
                          ->first();

        if (!$instructor) {
            return response()->json(['message' => 'Instructor not found'], 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'join_date' => 'nullable|date',
            'field' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $instructor->update($data);

        return response()->json($instructor);
    }

    // DELETE /api/admin/instructors/{id}
    public function destroy($id)
    {
        $instructor = User::where('id', $id)
                          ->where('role', 'instructor')
                          ->first();

        if (!$instructor) {
            return response()->json(['message' => 'Instructor not found'], 404);
        }

        // Only admin can delete
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Only admin can delete instructors'], 403);
        }

        $instructor->delete();

        return response()->json(['message' => 'Instructor removed successfully']);
    }
}
