<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migrasi lengkap untuk fitur rating.
 * - client_module_rating_settings: pengaturan aktif/nonaktif rating per modul per klien.
 * - nav_module_ratings: data rating dari pengguna (bintang + feedback + snapshot nama/email).
 *
 * Aman dijalankan pada DB yang sudah punya tabel (create hanya jika tabel belum ada).
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel pengaturan: aktif/nonaktif rating per client per module
        if (! Schema::hasTable('client_module_rating_settings')) {
            Schema::create('client_module_rating_settings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('client_id')->constrained('application_clients')->onDelete('cascade');
                $table->string('module_code');
                $table->boolean('is_rating_enabled')->default(false);
                $table->timestamps();

                $table->unique(['client_id', 'module_code'], 'unique_client_module_rating');
                $table->index('client_id');
                $table->index('module_code');
            });
        }

        // Tabel data rating dari user
        if (! Schema::hasTable('nav_module_ratings')) {
            Schema::create('nav_module_ratings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('client_id')->constrained('application_clients');
                $table->foreignId('application_user_id')->constrained('application_users');
                $table->string('user_name', 155)->nullable();
                $table->string('user_email', 155)->nullable();
                $table->string('module_code');
                $table->tinyInteger('rating_fitur')->unsigned();
                $table->tinyInteger('rating_kemudahan')->unsigned();
                $table->tinyInteger('rating_kenyamanan')->unsigned();
                $table->text('feedback')->nullable();
                $table->timestamps();

                $table->unique(
                    ['client_id', 'application_user_id', 'module_code'],
                    'unique_user_module_rating'
                );
                $table->index('module_code');
                $table->index('client_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nav_module_ratings');
        Schema::dropIfExists('client_module_rating_settings');
    }
};
