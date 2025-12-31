<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Instructors
        User::factory()->count(5)->state([
            'role' => 'instructor',
            'join_date' => now()->subDays(rand(10, 200)),
        ])->create();

        // Students
        User::factory()->count(20)->state([
            'role' => 'student',
            'join_date' => now()->subDays(rand(10, 200)),
        ])->create();
    }
}
