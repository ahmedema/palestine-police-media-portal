<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('article_id')->constrained('news_articles')->cascadeOnDelete();
            $table->string('short_tag', 80);
            $table->string('short_tag_en', 80);
            $table->string('short_title');
            $table->string('short_title_en');
            $table->string('eyebrow', 120);
            $table->string('eyebrow_en', 120);
            $table->string('title');
            $table->string('title_en');
            $table->text('summary');
            $table->text('summary_en');
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
