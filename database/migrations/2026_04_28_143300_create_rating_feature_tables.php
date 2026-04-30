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
        Schema::create('rating_question', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->text('question_description')->nullable();
            $table->string('question_type', 50);
            $table->string('question_category', 100)->nullable();
            $table->integer('position_order')->default(0);
            $table->string('created_by', 150)->nullable();
            $table->string('updated_by', 150)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
            $table->timestampTz('deleted_at')->nullable();
            $table->string('deleted_by', 150)->nullable();
            $table->index('deleted_at');
        });

        Schema::create('client_module_rating_settings', function (Blueprint $table) {
            $table->id();
            $table->string('module_code', 100)->unique();
            $table->boolean('is_rating_enabled')->default(true);
            $table->smallInteger('rating_start_month');
            $table->integer('window_duration');
            $table->string('rating_frequency', 50);
            $table->jsonb('rating_group_role_ids')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
            $table->timestampTz('deleted_at')->nullable();
            $table->index('deleted_at');
        });

        DB::statement('ALTER TABLE client_module_rating_settings ADD CONSTRAINT client_module_rating_settings_rating_start_month_check CHECK (rating_start_month BETWEEN 1 AND 12)');
        DB::statement('ALTER TABLE client_module_rating_settings ADD CONSTRAINT client_module_rating_settings_window_duration_check CHECK (window_duration > 0)');
        DB::statement("ALTER TABLE client_module_rating_settings ALTER rating_group_role_ids TYPE bigint[] USING COALESCE(rating_group_role_ids::text, '{}')::bigint[]");
        DB::statement("ALTER TABLE client_module_rating_settings ALTER COLUMN rating_group_role_ids SET DEFAULT '{}'");

        Schema::create('rating_group_role', function (Blueprint $table) {
            $table->id();
            $table->string('name_group', 150);
            $table->jsonb('roles');
            $table->jsonb('question_default_ids')->nullable();
            $table->jsonb('question_override_ids')->nullable();
            $table->boolean('is_override')->default(false);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
            $table->timestampTz('deleted_at')->nullable();
            $table->index('deleted_at');
        });

        DB::statement("ALTER TABLE rating_group_role ALTER roles TYPE text[] USING COALESCE(roles::text, '{}')::text[]");
        DB::statement("ALTER TABLE rating_group_role ALTER COLUMN roles SET DEFAULT '{}'");
        DB::statement("ALTER TABLE rating_group_role ALTER question_default_ids TYPE bigint[] USING COALESCE(question_default_ids::text, '{}')::bigint[]");
        DB::statement("ALTER TABLE rating_group_role ALTER COLUMN question_default_ids SET DEFAULT '{}'");
        DB::statement("ALTER TABLE rating_group_role ALTER question_override_ids TYPE bigint[] USING COALESCE(question_override_ids::text, '{}')::bigint[]");
        DB::statement("ALTER TABLE rating_group_role ALTER COLUMN question_override_ids SET DEFAULT '{}'");

        Schema::create('rating_question_config', function (Blueprint $table) {
            $table->id();
            $table->string('name_config', 150)->unique();
            $table->text('value_config')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
            $table->timestampTz('deleted_at')->nullable();
            $table->index('deleted_at');
        });

        Schema::create('rating_question_answer', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rating_question_id');
            $table->string('module_code', 100);
            $table->unsignedBigInteger('client_id');
            $table->text('value')->nullable();
            $table->string('username', 150)->nullable();
            $table->string('email')->nullable();
            $table->string('role', 100)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
            $table->timestampTz('deleted_at')->nullable();

            $table->foreign('rating_question_id', 'fk_rqa_question')
                ->references('id')
                ->on('rating_question')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('module_code', 'fk_rqa_module_code')
                ->references('module_code')
                ->on('client_module_rating_settings')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->index('rating_question_id', 'idx_rqa_rating_question_id');
            $table->index('module_code', 'idx_rqa_module_code');
            $table->index('client_id', 'idx_rqa_client_id');
            $table->index('deleted_at', 'idx_rating_question_answer_deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rating_question_answer');
        Schema::dropIfExists('rating_question_config');
        Schema::dropIfExists('rating_group_role');
        Schema::dropIfExists('client_module_rating_settings');
        Schema::dropIfExists('rating_question');
    }
};
