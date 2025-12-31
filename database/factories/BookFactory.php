<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

class BookFactory extends Factory
{
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 5, 100),
            'thumbnail' => 'https://via.placeholder.com/350x450.png/004444?text=Book+' . $this->faker->word(),

            // New fields from your update migration
            'downloads' => $this->faker->numberBetween(0, 500),
            'published_date' => $this->faker->date(),
            'file_url' => 'https://example.com/files/' . $this->faker->slug() . '.pdf',
            'status' => $this->faker->randomElement(['published', 'draft', 'archived']),

            'category_id' => Category::inRandomOrder()->value('id'),
        ];
    }
}
