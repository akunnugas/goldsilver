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
            if (Schema::hasColumn('nav_module_ratings', 'application_user_id')) {
                $table->dropForeign(['application_user_id']);
                // Hapus unique constraint lama yang menggunakan application_user_id
                $table->dropUnique('unique_user_module_rating');
                $table->dropColumn('application_user_id');
            }

            // Tambahkan unique constraint baru berbasis email snapshot
            if (! Schema::hasColumn('nav_module_ratings', 'user_email')) {
                // Secara normal kolom ini sudah ada dari migrasi sebelumnya,
                // jadi blok ini mestinya tidak dieksekusi.
                $table->string('user_email', 155)->nullable()->after('user_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nav_module_ratings', function (Blueprint $table) {
            if (! Schema::hasColumn('nav_module_ratings', 'application_user_id')) {
                $table->foreignId('application_user_id')
                    ->nullable()
                    ->constrained('application_users');
            }

            $table->dropUnique('unique_client_module_email_rating');

            $table->unique(
                ['client_id', 'application_user_id', 'module_code'],
                'unique_user_module_rating'
            );
        });
    }
};

