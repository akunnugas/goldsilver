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
        Schema::create('nav_module_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('application_clients');
            $table->foreignId('application_user_id')->constrained('application_users');
            $table->string('module_code');
            $table->tinyInteger('rating_fitur')->unsigned(); // 1-5
            $table->tinyInteger('rating_kemudahan')->unsigned(); // 1-5
            $table->tinyInteger('rating_kenyamanan')->unsigned(); // 1-5
            $table->timestamps();
            
            // Unique constraint: satu user hanya bisa rating sekali per modul per tenant
            $table->unique(['client_id', 'application_user_id', 'module_code'], 'unique_user_module_rating');
            
            // Index untuk query cepat
            $table->index('module_code');
            $table->index('client_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nav_module_ratings');
    }
};
