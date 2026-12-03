<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspirations', function (Blueprint $table): void {
            $table->index(['status', 'published_at'], 'inspirations_status_published_at_index');
            $table->index(['status', 'category', 'published_at'], 'inspirations_status_category_published_at_index');
        });
    }

    public function down(): void
    {
        Schema::table('inspirations', function (Blueprint $table): void {
            $table->dropIndex('inspirations_status_published_at_index');
            $table->dropIndex('inspirations_status_category_published_at_index');
        });
    }
};
