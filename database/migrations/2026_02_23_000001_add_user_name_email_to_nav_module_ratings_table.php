<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('nav_module_ratings', function (Blueprint $table) {
            $table->string('user_name', 155)->nullable()->after('application_user_id');
            $table->string('user_email', 155)->nullable()->after('user_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nav_module_ratings', function (Blueprint $table) {
            $table->dropColumn(['user_name', 'user_email']);
        });
    }
};
