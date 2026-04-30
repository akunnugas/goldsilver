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
        Schema::table('application_clients', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->string('sync_from')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_clients', function (Blueprint $table) {
            $table->dropColumn('is_active');
            $table->dropColumn('sync_from');
        });
    }
};
