<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AboutFactory extends Factory
{
    public function definition()
    {
        return [
            'title' => 'About Our Platform',
            'content' => fake()->paragraph(5),
            'image' => fake()->imageUrl(600, 400, 'office'),
        ];
    }
}
