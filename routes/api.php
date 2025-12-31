<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PasswordResetController;
use App\Http\Controllers\API\OTPController;
use App\Http\Controllers\API\CourseController;
use App\Http\Controllers\API\BookController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\FaqController;
use App\Http\Controllers\API\AboutController;

// Admin / instructor controllers
use App\Http\Controllers\API\AdminDashboardController;
use App\Http\Controllers\API\InstructorController;
use App\Http\Controllers\API\InstructorRequestController;
use App\Http\Controllers\API\NotificationController as AdminNotificationController;
use App\Http\Controllers\API\AttendanceController;
use App\Http\Controllers\API\CertificateController;
use App\Http\Controllers\API\DahboardController;
use App\Http\Controllers\API\InstructorCourseController;
use App\Http\Controllers\API\InstructorDashboardController;
use App\Http\Controllers\API\InstructorNotification;
use App\Http\Controllers\API\MarkController;
use App\Http\Controllers\API\StudentController;
use App\Http\Controllers\API\StudentsBookController;
use App\Http\Controllers\API\StudentsCourseController;
use App\Http\Controllers\API\StudentsNotificationController;
use App\Http\Controllers\HomeController as ControllersHomeController;

// -----------------------------------------------------------------------------
// AUTH + PUBLIC
// -----------------------------------------------------------------------------

// OTP + password reset
Route::post('/send-otp',        [OTPController::class, 'sendOtp']);
Route::post('/verify-otp',      [OTPController::class, 'verifyOtp']);
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password',  [PasswordResetController::class, 'reset']);

// Public auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Authenticated user (any role)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    [AuthController::class, 'user']);
});

// -----------------------------------------------------------------------------
// PUBLIC/BASIC CONTENT (requires login, any role)
// -----------------------------------------------------------------------------

Route::middleware('auth:sanctum')->group(function () {
    // Optional “home” endpoint that aggregates everything
    Route::get('/home', [ControllersHomeController::class, 'index']);

    // Lists used on landing pages / shared sections
    Route::get('/courses',    [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);
    Route::get('/books',      [BookController::class, 'index']);
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/faq',        [FaqController::class, 'index']);
    Route::get('/about',      [AboutController::class, 'index']);
});

// -----------------------------------------------------------------------------
// ADMIN AREA
// -----------------------------------------------------------------------------

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // Dashboard summary (top cards)
    Route::get('/', [AdminDashboardController::class, 'index']);

    // Students management + filters + bulk actions
    Route::get('students', [AdminDashboardController::class, 'students']);
    Route::post('students/create-certificates', [AdminDashboardController::class, 'createAllCertificates']);
    Route::post('students/print-all',           [AdminDashboardController::class, 'printAll']);

    // Courses table (add / edit / delete / approve / reject)
    Route::apiResource('courses', CourseController::class);
    Route::post('courses/{course}/approve', [CourseController::class, 'approve']);
    Route::post('courses/{course}/reject',  [CourseController::class, 'reject']);

    // Books table and CRUD
    Route::apiResource('books', BookController::class);

    // Instructors table and CRUD
    Route::apiResource('instructors', InstructorController::class);

    // Instructor requests (bottom section of instructors page)
    Route::get('instructor-requests',                 [InstructorRequestController::class, 'index']);
    Route::get('instructor-requests/{request}',       [InstructorRequestController::class, 'view']);
    Route::post('instructor-requests/{request}/accept', [InstructorRequestController::class, 'accept']);
    Route::post('instructor-requests/{request}/reject', [InstructorRequestController::class, 'reject']);

    // System notifications (green form on admin notifications page)
    Route::get('notifications',  [AdminNotificationController::class, 'index']);
    Route::post('notifications', [AdminNotificationController::class, 'store']);
});

// -----------------------------------------------------------------------------
// INSTRUCTOR AREA
// -----------------------------------------------------------------------------

Route::middleware(['auth:sanctum', 'role:instructor'])->prefix('instructor')->group(function () {

    // Dashboard card numbers and quick overview
    Route::get('/dashboard', [InstructorDashboardController::class, 'index']);

    // Instructor’s own courses (for “Courses” page list)
    // Add `index()` method in InstructorCourseController that returns
    // Course::where('instructor_id', auth()->id())->get();
    Route::get('/courses',  [InstructorCourseController::class, 'index']);
    Route::post('/courses', [InstructorCourseController::class, 'store']); // “Add New Course” modal

    // Students enrolled in a specific course (for attendance/marks table)
    Route::get('/courses/{id}/students', [StudentController::class, 'students']);

    // Attendance & marks management
    Route::post('/attendance',             [AttendanceController::class, 'store']);
    Route::get('/attendance/{course_id}',  [AttendanceController::class, 'courseAttendance']);

    Route::post('/marks',                  [MarkController::class, 'store']);
    Route::get('/marks/{course_id}',       [MarkController::class, 'courseMarks']);

    // Notifications list + mark as read
    Route::get('/notifications',           [InstructorNotification::class, 'index']);
    Route::post('/notifications/{id}/read',[InstructorNotification::class, 'markRead']);
});

// -----------------------------------------------------------------------------
// STUDENT AREA
// -----------------------------------------------------------------------------

// For these routes you will need the simple student controllers
// described earlier: StudentDashboardController, StudentCourseController,
// StudentBookController, StudentCertificateController, StudentNotificationController.

Route::middleware(['auth:sanctum', 'role:student'])->prefix('student')->group(function () {

    // Sidebar “Dashboard” (stats: enrolled, completed, certificates, unread notifications)
    Route::get('/dashboard', [DahboardController::class, 'index']);

    // “Courses” tab: online / on-site toggle and course cards
    Route::get('/courses',           [StudentsCourseController::class, 'index']);   // all my courses
    Route::get('/courses/online',    [StudentsCourseController::class, 'online']);  // my online
    Route::get('/courses/on-site',   [StudentsCourseController::class, 'onSite']);  // my on-site
    Route::get('/courses/{course}',  [StudentsCourseController::class, 'show']);    // course detail/lessons

    // “Books” tab: student library list and open book
    Route::get('/books',        [StudentsBookController::class, 'index']);
    Route::get('/books/{book}', [StudentsBookController::class, 'show']);

    // “Certificate” tab: list and view/download certificate
    Route::get('/certificates',              [CertificateController::class, 'index']);
    Route::get('/certificates/{certificate}',[CertificateController::class, 'show']);

    // “Notifications” tab: student notifications
    Route::get('/notifications',                    [StudentsNotificationController::class, 'index']);
    Route::post('/notifications/{notification}/read',[StudentsNotificationController::class, 'markAsRead']);
});
