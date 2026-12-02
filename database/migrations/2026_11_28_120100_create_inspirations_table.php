<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspirations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->index();
            $table->text('excerpt');
            $table->longText('content');
            $table->string('featured_image');
            $table->json('gallery_images')->nullable();
            $table->json('tags')->nullable();
            $table->string('author_name')->default('Covet House Editorial');
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('published')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspirations');
    }
};
