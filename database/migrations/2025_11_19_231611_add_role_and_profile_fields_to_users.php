<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // role: 'admin', 'instructor', 'student'
            $table->string('role')->default('student')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->date('join_date')->nullable()->after('phone');
            $table->string('field')->nullable()->after('join_date'); // instructor area
            $table->integer('students_count')->default(0)->after('field'); // cache
            $table->boolean('status')->default(true)->after('students_count'); // active/inactive
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role','phone','join_date','field','students_count','status']);
        });
    }
};
