<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            // Foreign Key: constrained() ensures the category exists.
            // cascadeOnDelete() removes posts if a category is deleted.
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            $table->string('title_en');
            $table->string('slug')->unique();
            $table->string('thumbnail')->nullable();
            $table->json('content_en');

            // Status Management
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();

            // Indexes for performance on high-traffic queries
            $table->index('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
