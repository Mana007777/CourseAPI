<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('type')->default('online')->after('language'); // online, onsite
            $table->string('location')->nullable()->after('type'); // for onsite
            $table->integer('duration_minutes')->default(0)->after('location');
            $table->integer('students_count')->default(0)->after('duration_minutes');
            $table->integer('video_count')->default(0)->after('students_count');
            $table->string('status')->default('published')->after('video_count'); // published/draft/archived
            $table->string('level')->nullable()->change(); // if not already string; safe guard
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['type','location','duration_minutes','students_count','video_count','status']);
        });
    }
};
