<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('featured_image_alt')->nullable();
            $table->string('image_credit')->nullable();
            $table->string('image_credit_url')->nullable();
            $table->string('tool_slug')->nullable();
            $table->timestamp('content_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn(['featured_image_alt', 'image_credit', 'image_credit_url', 'tool_slug', 'content_updated_at']);
        });
    }
};
