<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Attendances;
use App\Models\Course;
use App\Models\User;

class AttendancesFactory extends Factory
{
    protected $model = Attendances::class;

    public function definition()
    {
        $course = Course::inRandomOrder()->first() ?? Course::factory()->create();

        // Prefer an enrolled student
        $student = $course->students()->inRandomOrder()->first()
            ?? User::where('role', 'student')->inRandomOrder()->first()
            ?? User::factory()->state(['role' => 'student'])->create();

        return [
            'course_id'  => $course->id,
            'student_id' => $student->id,
            'date'       => $this->faker->dateTimeBetween('-30 days', 'now'),
            'status'     => $this->faker->boolean(85),
        ];
    }
}
