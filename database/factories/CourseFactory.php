<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Course;
use App\Models\Category;
use App\Models\User;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition()
    {
        return [
            'title'           => $this->faker->sentence(),
            'description'     => $this->faker->paragraph(),
            'material_link'   => $this->faker->url(),
            'thumbnail'       => $this->faker->imageUrl(400, 300, 'course'),
            'price'           => $this->faker->randomFloat(2, 10, 200),
            'discounted_price'=> null,
            'level'           => $this->faker->randomElement(['Beginner','Intermediate','Advanced']),
            'language'        => 'English',
            'category_id'     => Category::inRandomOrder()->value('id'),
            'instructor_id'   => User::where('role','instructor')->inRandomOrder()->value('id')
                                    ?? User::factory()->instructor()->create()->id,
            'type'            => $this->faker->randomElement(['online','onsite']),
            'location'        => $this->faker->address(),
            'duration_minutes'=> rand(30, 240),
            'students_count'  => 0,
            'video_count'     => rand(0, 20),
            'status'          => 'published',
            'approval_status' => $this->faker->randomElement(['pending','accepted','rejected']),
            'max_students'    => rand(10, 50),
        ];
    }
}
