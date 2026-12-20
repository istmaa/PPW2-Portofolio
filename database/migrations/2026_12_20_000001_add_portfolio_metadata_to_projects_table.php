<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('project_type', 30)->default('sample')->after('status');
            $table->boolean('is_featured')->default(false)->after('project_type');
            $table->string('repository_url', 255)->nullable()->after('thumbnail');
            $table->string('live_url', 255)->nullable()->after('repository_url');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['project_type', 'is_featured', 'repository_url', 'live_url']);
        });
    }
};
