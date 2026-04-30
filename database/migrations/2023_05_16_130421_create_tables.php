<?php

use Illuminate\Database\Migrations\Migration;
use App\Helpers\Blueprint;
use App\Helpers\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Application table
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('application_id')->unique();
            $table->string('application_secret')->unique();
            $table->string('logo_url')->nullable();
            $table->log(isSoftdelete: true, userLog: true);
        });

        // Application permission table
        Schema::create('application_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->log(isSoftdelete: true);
        });

        // Application role table
        Schema::create('application_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained();
            $table->string('name');
            $table->string('role_code', 100);
            $table->log(isSoftdelete: true, userLog: true);
        });

        // Module table
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('application_id')->constrained();
            $table->string('module_code');
            $table->string('base_path');
            $table->log(isSoftdelete: true, userLog: true);
        });

        // Navigation table
        Schema::create('navigations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained();
            $table->foreignId('application_role_id')->constrained();
            $table->string('navigation_code');
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->integer('order')->nullable();
            $table->string('file_url')->nullable();
            $table->boolean('is_published')->default(false);
            $table->log(isSoftdelete: true, userLog: true);
        });

        // Navigation step table
        Schema::create('navigation_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('navigation_id')->constrained();
            $table->string('name');
            $table->string('description')->nullable();
            $table->integer('order')->nullable();
            $table->string('file_url')->nullable();
            $table->string('path');
            $table->log(isSoftdelete: true, userLog: true);
        });

        // Application client table
        Schema::create('application_clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications');
            $table->string('code');
            $table->string('name');
            $table->timestamps();
        });

        // Application user table
        Schema::create('application_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained();
            $table->string('reference_code');
            $table->foreignId('client_id')->constrained('application_clients');
            $table->string('name');
            $table->string('email');
            $table->log(isSoftdelete: true);
        });

        // Application user role table
        Schema::create('application_users_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_user_id')->constrained();
            $table->string('role_code', 100);
            $table->log(isSoftdelete: true);
        });

        // Step progress table
        Schema::create('step_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_users_role_id')->constrained();
            $table->foreignId('navigation_step_id')->constrained();
            $table->boolean('is_done')->default(false);
            $table->log(isSoftdelete: true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('step_progress');
        Schema::dropIfExists('application_users_roles');
        Schema::dropIfExists('application_users');
        Schema::dropIfExists('application_clients');
        Schema::dropIfExists('navigation_steps');
        Schema::dropIfExists('navigations');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('application_roles');
        Schema::dropIfExists('application_permissions');
        Schema::dropIfExists('applications');
    }
};
