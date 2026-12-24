<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('projects', 'project_url') && ! Schema::hasColumn('projects', 'url')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->renameColumn('project_url', 'url');
            });
        }

        if (! Schema::hasColumn('projects', 'url')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('url')->nullable();
            });
        }

        if (! Schema::hasColumn('projects', 'tech_stack')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->json('tech_stack')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('projects', 'tech_stack')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('tech_stack');
            });
        }

        if (Schema::hasColumn('projects', 'url') && ! Schema::hasColumn('projects', 'project_url')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->renameColumn('url', 'project_url');
            });
        }
    }
};
