<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Category;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition()
    {
        // Random name from the list
        $name = $this->faker->randomElement([
            'Programming', 'Web Development', 'Design', 'Business',
            'Cybersecurity', 'AI & Machine Learning', 'Data Science'
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
