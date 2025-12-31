<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // student
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->enum('learning_mode', ['online', 'on_site'])->nullable();
            $table->decimal('progress', 5, 2)->default(0); // 0–100
            $table->date('enrolled_at')->nullable();
            $table->date('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
