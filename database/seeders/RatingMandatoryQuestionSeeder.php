<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder untuk 3 pertanyaan wajib rating (fixed, read-only).
 * Data ini tidak boleh dihapus/diarsipkan melalui UI.
 */
class RatingMandatoryQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $mandatory = [
            [
                'id' => 1,
                'question' => 'Kemudahan Penggunaan (CES)',
                'question_description' => 'Seberapa mudah Anda menggunakan fitur/modul ini?',
                'is_mandatory' => true,
                'scale_min' => 1,
                'scale_max' => 5,
                'label_min' => 'Sangat Sulit',
                'label_max' => 'Sangat Mudah',
                'question_type' => 'mandatory',
                'question_category' => 'CES',
                'position_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'question' => 'Kesediaan Merekomendasikan (NPS)',
                'question_description' => 'Seberapa besar kemungkinan Anda merekomendasikan produk ini kepada orang lain?',
                'is_mandatory' => true,
                'scale_min' => 1,
                'scale_max' => 10,
                'label_min' => 'Sangat Tidak Merekomendasikan',
                'label_max' => 'Sangat Merekomendasikan',
                'question_type' => 'mandatory',
                'question_category' => 'NPS',
                'position_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'question' => 'Kualitas Layanan Tim Sevima',
                'question_description' => 'Bagaimana penilaian Anda terhadap kualitas layanan dari Tim Sevima?',
                'is_mandatory' => true,
                'scale_min' => 1,
                'scale_max' => 5,
                'label_min' => 'Sangat Tidak Membantu',
                'label_max' => 'Sangat Membantu',
                'question_type' => 'mandatory',
                'question_category' => 'SERVICE',
                'position_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($mandatory as $data) {
            DB::table('rating_question')->updateOrInsert(
                ['id' => $data['id']],
                $data
            );
        }
    }
}
