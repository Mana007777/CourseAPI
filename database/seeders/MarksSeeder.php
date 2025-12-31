<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Marks;

class MarksSeeder extends Seeder
{
    public function run(): void
    {
        Marks::factory()->count(200)->create();
    }
}
