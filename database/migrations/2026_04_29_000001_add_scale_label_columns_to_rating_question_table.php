<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan kolom scale_min, scale_max, label_min, label_max, is_mandatory ke tabel rating_question
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('rating_question', function (Blueprint $table) {
            $table->boolean('is_mandatory')->default(false)->after('question_description');
            $table->integer('scale_min')->default(1)->after('is_mandatory');
            $table->integer('scale_max')->default(5)->after('scale_min');
            $table->string('label_min', 100)->nullable()->after('scale_max');
            $table->string('label_max', 100)->nullable()->after('label_min');
        });
    }

    public function down(): void
    {
        Schema::table('rating_question', function (Blueprint $table) {
            $table->dropColumn(['is_mandatory', 'scale_min', 'scale_max', 'label_min', 'label_max']);
        });
    }
};
