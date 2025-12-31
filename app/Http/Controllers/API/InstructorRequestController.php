<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\InstructorRequest;
use App\Models\User;
use App\Http\Controllers\Controller;

class InstructorRequestController extends Controller
{
    public function index()
    {
        return InstructorRequest::with('user')->paginate(12);
    }

    public function view(InstructorRequest $requestModel)
    {
        return $requestModel->load('user');
    }

    public function accept(Request $request, InstructorRequest $requestModel)
    {
        // set user role to instructor
        $user = $requestModel->user;
        $user->role = 'instructor';
        $user->join_date = $request->input('join_date', now()->toDateString());
        $user->save();

        $requestModel->status = 'accepted';
        $requestModel->save();

        // optional: send message to instructor
        return response()->json(['message'=>'Instructor accepted']);
    }

    public function reject(Request $request, InstructorRequest $requestModel)
    {
        $requestModel->status = 'rejected';
        $requestModel->save();
        // store admin message if provided
        // $requestModel->admin_message = $request->input('message');
        return response()->json(['message'=>'Instructor request rejected']);
    }
}
