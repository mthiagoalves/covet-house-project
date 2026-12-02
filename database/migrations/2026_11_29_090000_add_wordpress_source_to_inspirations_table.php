<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspirations', function (Blueprint $table) {
            $table->string('source', 32)->default('dashboard')->after('id')->index();
            $table->unsignedBigInteger('wordpress_post_id')->nullable()->unique()->after('source');
        });
    }

    public function down(): void
    {
        Schema::table('inspirations', function (Blueprint $table) {
            $table->dropUnique(['wordpress_post_id']);
            $table->dropIndex(['source']);
            $table->dropColumn(['source', 'wordpress_post_id']);
        });
    }
};
