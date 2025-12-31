<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        $course = Course::inRandomOrder()->first() ?? Course::factory()->create();
        $student = User::where('role', 'student')->inRandomOrder()->first()
            ?? User::factory()->state(['role' => 'student'])->create();

        $enrolledAt = $this->faker->dateTimeBetween('-60 days', 'now');
        $completed   = $this->faker->boolean(40); // 40% completed
        $completedAt = $completed
            ? $this->faker->dateTimeBetween($enrolledAt, 'now')
            : null;

        return [
            'user_id'       => $student->id,
            'course_id'     => $course->id,
            'learning_mode' => $this->faker->randomElement(['online', 'on_site']),
            'progress'      => $completed ? 100 : $this->faker->numberBetween(0, 99),
            'enrolled_at'   => $enrolledAt,
            'completed_at'  => $completedAt,
        ];
    }
}
