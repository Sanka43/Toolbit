<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tools', function (Blueprint $table) {
            $table->dropColumn('module_name');
        });

        Schema::table('tools', function (Blueprint $table) {
            $table->string('repo_url')->nullable()->after('description');
            $table->string('homepage_url')->nullable()->after('repo_url');
            $table->string('download_url', 500)->nullable()->after('homepage_url');
            $table->string('fallback_url', 500)->nullable()->after('download_url');
            $table->json('downloads')->nullable()->after('fallback_url');
            $table->string('version', 50)->nullable()->after('downloads');
            $table->timestamp('released_at')->nullable()->after('version');
            $table->json('platforms')->nullable()->after('released_at');
            $table->string('file_size', 50)->nullable()->after('platforms');
            $table->string('license', 50)->nullable()->after('file_size');
            $table->json('features')->nullable()->after('license');
            $table->json('screenshots')->nullable()->after('features');
            $table->timestamp('release_checked_at')->nullable()->after('sort_order');
            $table->text('release_notes')->nullable()->after('release_checked_at');
        });
    }

    public function down(): void
    {
        Schema::table('tools', function (Blueprint $table) {
            $table->dropColumn([
                'repo_url', 'homepage_url', 'download_url', 'fallback_url', 'downloads', 'version', 'released_at',
                'platforms', 'file_size', 'license', 'features', 'screenshots', 'release_checked_at', 'release_notes',
            ]);
        });

        Schema::table('tools', function (Blueprint $table) {
            $table->string('module_name')->default('');
        });
    }
};
