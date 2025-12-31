<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            InstructorSeeder::class,
            CategorySeeder::class,
            UserSeeder::class,
            BookSeeder::class,
            CourseSeeder::class,
            LessonSeeder::class,
            InstructorRequestSeeder::class,
            NotificationSeeder::class,
            FaqSeeder::class,
            AboutSeeder::class,
            MarksSeeder::class,
            AttendanceSeeder::class,
        ]);
    }
}
