<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Programming', 'Web Development', 'Design', 'Business',
            'Cybersecurity', 'AI & Machine Learning', 'Data Science'
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['name' => $name], // prevents duplicate entries
                ['slug' => Str::slug($name)]
            );
        }
    }
}
