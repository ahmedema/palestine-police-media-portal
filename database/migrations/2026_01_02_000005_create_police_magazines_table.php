<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('police_magazines', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('issue_title');
            $table->string('issue_number', 60)->nullable();
            $table->string('published_date', 60)->nullable();
            $table->string('cover_image_path');
            $table->string('pdf_path');
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('police_magazines');
    }
};
