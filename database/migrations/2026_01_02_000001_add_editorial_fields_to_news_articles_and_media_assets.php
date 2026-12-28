<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->string('province', 80)->nullable()->after('location')->index();
            $table->string('news_type', 60)->default('مقال')->after('province');
            $table->unsignedInteger('views_count')->default(0)->after('is_featured');
            $table->boolean('is_active')->default(true)->after('views_count')->index();
        });

        Schema::table('media_assets', function (Blueprint $table) {
            $table->string('video_path')->nullable()->after('image_path');
            $table->string('file_path')->nullable()->after('video_path');
        });
    }

    public function down(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->dropColumn(['province', 'news_type', 'views_count', 'is_active']);
        });

        Schema::table('media_assets', function (Blueprint $table) {
            $table->dropColumn(['video_path', 'file_path']);
        });
    }
};
