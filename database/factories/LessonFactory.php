<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Course;
use App\Models\Lesson;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        $course = Course::inRandomOrder()->first() ?? Course::factory()->create();

        return [
            'course_id'   => $course->id,
            'title'       => 'Lesson: '.$this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'video_url'   => 'https://youtu.be/'.$this->faker->bothify('########'),
            'order'       => $this->faker->numberBetween(1, 20),
        ];
    }
}
