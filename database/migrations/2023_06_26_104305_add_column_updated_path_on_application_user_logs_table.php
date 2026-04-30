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
        Schema::table('application_user_logs', function (Blueprint $table) {
            $table->renameColumn('location_url', 'origin');
            $table->string('updated_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_user_logs', function (Blueprint $table) {
            $table->dropColumn('updated_path');
        });
    }
};
