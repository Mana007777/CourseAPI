<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Notification;

class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->value('id')
                          ?? User::factory()->create()->id,
            'title' => $this->faker->sentence(),
            'message' => $this->faker->paragraph(),
            'read_at' => null,
        ];
    }
}
