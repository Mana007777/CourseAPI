<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\InstructorRequest;
use App\Models\User;

class InstructorRequestFactory extends Factory
{
    protected $model = InstructorRequest::class;

    public function definition()
    {
        return [
            'user_id' => User::where('role', 'instructor')->inRandomOrder()->value('id')
                          ?? User::factory()->create(['role' => 'instructor'])->id,
            'message' => $this->faker->sentence(),
            'status' => 'pending',
        ];
    }
}
