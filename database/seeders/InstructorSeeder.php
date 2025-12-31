<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InstructorSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'instructor@example.com'],
            [
                'name' => 'Default Instructor',
                'password' => Hash::make('password123'), // change in production
                'role' => 'instructor',
                'email_verified_at' => now(),
                'join_date' => now()->toDateString(),
            ]
        );
    }
}
