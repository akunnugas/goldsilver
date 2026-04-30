<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('changelogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications');
            $table->string('version', 50);
            $table->string('slug', 150);
            $table->date('release_date');
            $table->text('description')->nullable();
            $table->text('image_overview')->nullable();
            $table->string('platform', 50)->nullable();
            $table->string('severity', 50)->nullable();
            $table->string('locale', 20)->nullable();
            $table->boolean('is_published')->default(false);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        DB::statement('CREATE INDEX ON changelogs (application_id, release_date) INCLUDE (id, slug) WHERE is_published = true');

        Schema::create('changelog_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('changelog_id')->constrained('changelogs');
            $table->foreignId('module_id')->constrained('modules');
            $table->jsonb('role_ids');
            $table->text('title');
            $table->string('type', 50);
            $table->integer('sort_order');
            $table->text('description')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->index(['changelog_id', 'module_id']);
        });

        // karena di migration belum bisa array
        DB::statement('ALTER TABLE changelog_details ALTER role_ids TYPE bigint[] USING NULL');

        Schema::create('changelog_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('changelog_id')->constrained('changelogs');
            $table->foreignId('module_id')->constrained('modules');
            $table->foreignId('user_id')->constrained('application_users');
            $table->foreignId('role_id')->constrained('application_roles');
            $table->timestamp('last_read_at')->nullable();
            $table->index(['changelog_id', 'module_id', 'user_id', 'role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('changelog_reads');
        Schema::dropIfExists('changelog_details');
        Schema::dropIfExists('changelogs');
    }
};
