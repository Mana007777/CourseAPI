<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\User;
use Carbon\Carbon;

class CourseSeeder extends Seeder
{
    public function run()
    {
        // create courses
        Course::factory()->count(15)->create();

        $courses = Course::all();

        foreach ($courses as $course) {
            $students = User::where('role', 'student')
                ->inRandomOrder()
                ->take(rand(5, 15))
                ->get();

            foreach ($students as $student) {
                $enrolledAt = Carbon::now()->subDays(rand(5, 60));
                $completed  = rand(0, 1) === 1;
                $completedAt = $completed ? Carbon::now()->subDays(rand(0, 5)) : null;

                $course->students()->attach($student->id, [
                    'learning_mode' => $course->type === 'online' ? 'online' : 'on_site',
                    'progress'      => $completed ? 100 : rand(0, 99),
                    'enrolled_at'   => $enrolledAt,
                    'completed_at'  => $completedAt,
                ]);
            }
        }
    }
}
