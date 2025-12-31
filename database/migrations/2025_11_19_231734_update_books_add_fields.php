<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->integer('downloads')->default(0)->after('thumbnail');
            $table->date('published_date')->nullable()->after('downloads');
            $table->string('file_url')->nullable()->after('published_date');
            $table->string('status')->default('published')->after('file_url'); // published, draft, archived
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['downloads','published_date','file_url','status']);
        });
    }
};
