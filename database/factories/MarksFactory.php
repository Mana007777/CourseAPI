<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Marks;
use App\Models\Course;
use App\Models\User;

class MarksFactory extends Factory
{
    protected $model = Marks::class;

    public function definition()
    {
        $course = Course::inRandomOrder()->first() ?? Course::factory()->create();

        $student = $course->students()->inRandomOrder()->first()
            ?? User::where('role', 'student')->inRandomOrder()->first()
            ?? User::factory()->state(['role' => 'student'])->create();

        return [
            'course_id'  => $course->id,
            'student_id' => $student->id,
            'day_number' => rand(1, 30),
            'mark'       => rand(0, 10),
        ];
    }
}
