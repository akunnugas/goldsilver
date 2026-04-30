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
        Schema::create('client_module_rating_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('application_clients')->onDelete('cascade');
            $table->string('module_code');
            $table->boolean('is_rating_enabled')->default(false);
            $table->timestamps();
            
            // Unique: satu client hanya punya satu setting per module
            $table->unique(['client_id', 'module_code'], 'unique_client_module_rating');
            
            // Index untuk query cepat
            $table->index('client_id');
            $table->index('module_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_module_rating_settings');
    }
};
