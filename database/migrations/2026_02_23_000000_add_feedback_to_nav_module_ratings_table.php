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
            $table->text('feedback')->nullable()->after('rating_kenyamanan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nav_module_ratings', function (Blueprint $table) {
            $table->dropColumn('feedback');
        });
    }
};
