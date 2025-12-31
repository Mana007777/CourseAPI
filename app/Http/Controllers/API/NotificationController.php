<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\AdminNotification;
use App\Http\Controllers\Controller;
class NotificationController extends Controller
{
    public function index() { return AdminNotification::paginate(12); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'send_to'=>'required|string',
            'category_id'=>'nullable|exists:categories,id',
            'subject'=>'nullable|string',
            'message'=>'required|string'
        ]);
        $note = AdminNotification::create($data);
        // implement broadcast/dispatch to users as needed
        return response()->json($note,201);
    }
}
