<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InstructorRequest;

class InstructorRequestSeeder extends Seeder
{
    public function run(): void
    {
        InstructorRequest::factory()->count(10)->create();
    }
}
