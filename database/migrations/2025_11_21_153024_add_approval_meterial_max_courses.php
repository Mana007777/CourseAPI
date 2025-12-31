<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->enum('mode', ['online', 'on_site'])->default('online')->after('language');
            $table->enum('approval_status', ['pending', 'accepted', 'rejected'])->default('pending')->after('status');
            $table->string('material_link')->nullable()->after('description');
            $table->integer('max_students')->default(0)->after('material_link');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['approval_status', 'material_link', 'max_students']);
        });
    }
};
