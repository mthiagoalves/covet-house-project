<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->string('category')->index();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('featured_image');
            $table->json('gallery_images')->nullable();
            $table->json('tags')->nullable();
            $table->string('author_name')->default('Covet House Editorial');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('featured_order')->default(0);
            $table->string('status')->default('published');
            $table->timestamp('published_at')->nullable()->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('source')->default('dashboard');
            $table->unsignedBigInteger('wordpress_post_id')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'published_at']);
            $table->index(['status', 'is_featured', 'featured_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
