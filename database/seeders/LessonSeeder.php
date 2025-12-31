<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lesson;
use App\Models\Course;

class LessonSeeder extends Seeder
{
    public function run()
    {
        $courses = Course::all();

        foreach ($courses as $course) {
            Lesson::factory()
                ->count(rand(3, 10))
                ->state([
                    'course_id' => $course->id,
                ])
                ->create();
        }
    }
}
