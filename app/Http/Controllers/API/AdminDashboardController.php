<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Book;
use App\Models\InstructorRequest;
use App\Models\AdminNotification;
use App\Http\Controllers\Controller;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // assume auth middleware
        $this->middleware(function ($request, $next) {
            if (!auth()->user() || !auth()->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index()
    {
        // return small dashboard summary
        return response()->json([
            'students' => User::where('role', 'student')->count(),
            'courses' => Course::count(),
            'books' => Book::count(),
            'instructor' => InstructorRequest::where('status', 'pending')->count(),
            'notifications' => AdminNotification::count(),
        ]);
    }

    // Students panel: filters: completion, type, learning_mode, enrollment_date
    public function students(Request $request)
    {
        $q = User::where('role', 'student')->with(['enrollments.course']);

        // Filter by student ID
        if ($request->filled('id')) {
            $q->where('id', $request->input('id'));
        }

        // Existing filters
        if ($request->filled('course_completion')) {
            $comp = $request->input('course_completion'); // completed or not_completed
            if ($comp === 'completed') {
                $q->whereHas('enrollments', fn($s) => $s->whereNotNull('completed_at'));
            } elseif ($comp === 'not_completed') {
                $q->whereHas('enrollments', fn($s) => $s->whereNull('completed_at'));
            }
        }

        if ($request->filled('course_type')) {
            $type = $request->input('course_type');
            $q->whereHas('enrollments.course', fn($c) => $c->where('type', $type));
        }

        if ($request->filled('learning_mode')) {
            $lm = $request->input('learning_mode');
            $q->whereHas('enrollments', fn($e) => $e->where('learning_mode', $lm));
        }

        if ($request->filled('enrolled_from') || $request->filled('enrolled_to')) {
            $from = $request->input('enrolled_from');
            $to = $request->input('enrolled_to');
            $q->whereHas('enrollments', function ($e) use ($from, $to) {
                if ($from) $e->whereDate('enrolled_at', '>=', $from);
                if ($to) $e->whereDate('enrolled_at', '<=', $to);
            });
        }

        $students = $q->paginate(15);

        return response()->json($students);
    }


    // Create all certificates (stub)
    public function createAllCertificates(Request $request)
    {
        // loop through eligible students & generate certificates
        // For now return a message; implement PDF generation as needed
        return response()->json(['message' => 'Certificates generation queued (implement PDF logic)']);
    }

    public function printAll(Request $request)
    {
        // Returns summary or generate bulk print file
        return response()->json(['message' => 'Print all triggered (implement printer/export logic)']);
    }
}
