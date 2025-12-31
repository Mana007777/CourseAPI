<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\AdminNotification;
use App\Models\Category;

class AdminNotificationFactory extends Factory
{
    protected $model = AdminNotification::class;

    public function definition(): array
    {
        return [
            'send_to' => $this->faker->randomElement(['all', 'students', 'instructors']),
            'category_id' => Category::inRandomOrder()->value('id'),
            'subject' => $this->faker->sentence(),
            'message' => $this->faker->paragraph(),
            'meta' => null,
        ];
    }
}
