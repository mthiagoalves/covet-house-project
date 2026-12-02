<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspirations', function (Blueprint $table) {
            if (! Schema::hasColumn('inspirations', 'subtitle')) {
                $table->string('subtitle')->nullable()->after('title');
            }

            if (! Schema::hasColumn('inspirations', 'content_blocks')) {
                $table->json('content_blocks')->nullable()->after('content');
            }

            if (! Schema::hasColumn('inspirations', 'featured_product_slugs')) {
                $table->json('featured_product_slugs')->nullable()->after('content_blocks');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inspirations', function (Blueprint $table) {
            $table->dropColumn(['subtitle', 'content_blocks', 'featured_product_slugs']);
        });
    }
};
