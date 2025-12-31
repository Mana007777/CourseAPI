<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendances;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        Attendances::factory()->count(200)->create();
    }
}
