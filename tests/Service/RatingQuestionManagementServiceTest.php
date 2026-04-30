<?php

namespace Tests\Service;

use App\Models\RatingQuestion;
use App\Services\RatingQuestionManagementService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/**
 * Test Service: RatingQuestionManagementService
 *
 * Pertanyaan wajib (id 1-3) bersifat read-only.
 * Pertanyaan opsional: dapat dibuat, diedit, diarsipkan, di-restore.
 *
 * CATATAN: Test ini menggunakan DatabaseTransactions, sehingga semua perubahan
 * di-rollback setelah setiap test. Data production TIDAK akan terhapus.
 */
class RatingQuestionManagementServiceTest extends TestCase
{
    use DatabaseTransactions, WithFaker;

    /** @var RatingQuestionManagementService */
    private RatingQuestionManagementService $service;

    /** @var array */
    private array $auth;

    protected function setUp(): void
    {
        parent::setUp();

        $this->auth = ['username' => 'admin@sevima.com'];
        $this->service = RatingQuestionManagementService::create($this->auth);

        // Seed mandatory questions jika belum ada (idempotent)
        $this->seedMandatoryQuestions();
    }

    /**
     * Buat 3 pertanyaan wajib di database untuk test (menggunakan updateOrInsert agar idempotent).
     */
    private function seedMandatoryQuestions(): void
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
            ],
            [
                'id' => 2,
                'question' => 'Kesediaan Merekomendasikan (NPS)',
                'question_description' => 'Seberapa besar kemungkinan Anda merekomendasikan produk ini?',
                'is_mandatory' => true,
                'scale_min' => 1,
                'scale_max' => 10,
                'label_min' => 'Sangat Tidak Merekomendasikan',
                'label_max' => 'Sangat Merekomendasikan',
                'question_type' => 'mandatory',
                'question_category' => 'NPS',
                'position_order' => 2,
            ],
            [
                'id' => 3,
                'question' => 'Kualitas Layanan Tim Sevima',
                'question_description' => 'Bagaimana penilaian Anda terhadap kualitas layanan Tim Sevima?',
                'is_mandatory' => true,
                'scale_min' => 1,
                'scale_max' => 5,
                'label_min' => 'Sangat Tidak Membantu',
                'label_max' => 'Sangat Membantu',
                'question_type' => 'mandatory',
                'question_category' => 'SERVICE',
                'position_order' => 3,
            ],
        ];

        foreach ($mandatory as $data) {
            DB::table('rating_question')->updateOrInsert(
                ['id' => $data['id']],
                $data
            );
        }

        // Ripristina la sequenza PostgreSQL dopo inserimento esplicito degli ID
        // per evitare conflitti quando si creano nuovi record
        DB::statement("SELECT setval('rating_question_id_seq', COALESCE((SELECT MAX(id) FROM rating_question), 0) + 1, false)");
    }

    // -----------------------------------------------------------------------
    // AC-1.1: Admin dapat melihat pertanyaan wajib (read-only)
    // -----------------------------------------------------------------------

    /** Scenario 1.1-Positive: Melihat 3 pertanyaan wajib */
    public function test_get_all_returns_three_mandatory_questions(): void
    {
        $result = $this->service->getAll();

        $this->assertArrayHasKey('mandatory', $result);
        $this->assertCount(3, $result['mandatory']);
    }

    /** Pertanyaan wajib is_mandatory = true */
    public function test_mandatory_questions_are_marked_as_mandatory(): void
    {
        $result = $this->service->getAll();

        foreach ($result['mandatory'] as $q) {
            $this->assertTrue((bool) $q['is_mandatory']);
        }
    }

    /** Pertanyaan wajib: CES, NPS, Service ada */
    public function test_mandatory_questions_contain_ces_nps_service(): void
    {
        $result = $this->service->getAll();
        $labels = array_column($result['mandatory'], 'question');

        $this->assertContains('Kemudahan Penggunaan (CES)', $labels);
        $this->assertContains('Kesediaan Merekomendasikan (NPS)', $labels);
        $this->assertContains('Kualitas Layanan Tim Sevima', $labels);
    }

    /** CES scale_max = 5, NPS scale_max = 10, Service scale_max = 5 */
    public function test_mandatory_questions_have_correct_scales(): void
    {
        $result = $this->service->getAll();
        $byLabel = [];
        foreach ($result['mandatory'] as $q) {
            $byLabel[$q['question']] = $q;
        }

        $this->assertEquals(5, $byLabel['Kemudahan Penggunaan (CES)']['scale_max']);
        $this->assertEquals(10, $byLabel['Kesediaan Merekomendasikan (NPS)']['scale_max']);
        $this->assertEquals(5, $byLabel['Kualitas Layanan Tim Sevima']['scale_max']);
    }

    /** Scenario 1.1-Negative: Tidak bisa edit pertanyaan wajib */
    public function test_cannot_edit_mandatory_question(): void
    {
        $this->expectException(\Exception::class);

        $this->service->update(1, [
            'question' => 'Perubahan tidak boleh',
            'scale_max' => 5,
            'label_min' => 'X',
            'label_max' => 'Y',
        ]);
    }

    /** Scenario 1.1-Negative-2: Tidak bisa arsipkan pertanyaan wajib */
    public function test_cannot_archive_mandatory_question(): void
    {
        $this->expectException(\Exception::class);

        $this->service->archive(1);
    }

    // -----------------------------------------------------------------------
    // AC-1.2: Admin dapat membuat pertanyaan opsional baru
    // -----------------------------------------------------------------------

    /** Scenario 1.2-Positive: Berhasil membuat pertanyaan opsional baru */
    public function test_create_optional_question_success(): void
    {
        $question = $this->service->createQuestion([
            'question' => 'Kecepatan Respon Sistem',
            'scale_max' => 7,
            'label_min' => 'Sangat Lambat',
            'label_max' => 'Sangat Cepat',
        ]);

        $this->assertInstanceOf(RatingQuestion::class, $question);
        $this->assertEquals('Kecepatan Respon Sistem', $question->question);
        $this->assertEquals(7, $question->scale_max);
        $this->assertFalse((bool) $question->is_mandatory);
        $this->assertNull($question->deleted_at);

        $this->assertDatabaseHas('rating_question', [
            'question' => 'Kecepatan Respon Sistem',
            'is_mandatory' => false,
            'scale_max' => 7,
        ]);
    }

    /** Scenario 1.2-Negative: Gagal karena label duplikat */
    public function test_create_optional_question_fails_with_duplicate_label(): void
    {
        $this->service->createQuestion([
            'question' => 'Kecepatan Sistem',
            'scale_max' => 5,
            'label_min' => 'Lambat',
            'label_max' => 'Cepat',
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Label pertanyaan sudah digunakan.');

        $this->service->createQuestion([
            'question' => 'Kecepatan Sistem',
            'scale_max' => 5,
            'label_min' => 'Sangat Lambat',
            'label_max' => 'Sangat Cepat',
        ]);
    }

    /** Scenario 1.2-Negative-2: Gagal karena scale_max di luar rentang */
    public function test_create_optional_question_fails_with_invalid_scale_max(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->createQuestion([
            'question' => 'Pertanyaan Baru',
            'scale_max' => 15,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);
    }

    /** scale_max = 4 juga tidak valid */
    public function test_create_optional_question_fails_with_scale_max_below_5(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->createQuestion([
            'question' => 'Pertanyaan Scale Kecil',
            'scale_max' => 4,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);
    }

    /** label_min wajib diisi */
    public function test_create_optional_question_fails_without_label_min(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->createQuestion([
            'question' => 'Pertanyaan Tanpa Label Min',
            'scale_max' => 5,
            'label_min' => '',
            'label_max' => 'Max',
        ]);
    }

    /** question wajib diisi */
    public function test_create_optional_question_fails_without_question(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->createQuestion([
            'question' => '',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);
    }

    // -----------------------------------------------------------------------
    // AC-1.3: Admin dapat mengedit pertanyaan opsional
    // -----------------------------------------------------------------------

    /** Scenario 1.3-Positive: Berhasil mengedit pertanyaan opsional */
    public function test_update_optional_question_success(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Kecepatan Respon Sistem',
            'scale_max' => 7,
            'label_min' => 'Sangat Lambat',
            'label_max' => 'Sangat Cepat',
        ]);

        $updated = $this->service->update($created->id, [
            'question' => 'Kecepatan Sistem',
            'scale_max' => 10,
            'label_min' => 'Lambat',
            'label_max' => 'Cepat',
        ]);

        $this->assertEquals('Kecepatan Sistem', $updated->question);
        $this->assertEquals(10, $updated->scale_max);
    }

    /** Edit pertanyaan opsional dengan question sama (tidak duplikat diri sendiri) */
    public function test_update_optional_question_with_same_label_not_duplicate(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Pertanyaan Unik',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);

        // Edit dengan question yang sama (tidak boleh error duplikat)
        $updated = $this->service->update($created->id, [
            'question' => 'Pertanyaan Unik',
            'scale_max' => 7,
            'label_min' => 'Min Baru',
            'label_max' => 'Max Baru',
        ]);

        $this->assertEquals(7, $updated->scale_max);
    }

    // -----------------------------------------------------------------------
    // AC-1.4: Admin dapat mengarsipkan dan me-restore pertanyaan opsional
    // -----------------------------------------------------------------------

    /** Scenario 1.4-Positive: Berhasil mengarsipkan pertanyaan opsional */
    public function test_archive_optional_question_success(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Pertanyaan Akan Diarsipkan',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);

        $archived = $this->service->archive($created->id);

        $this->assertNotNull($archived->deleted_at);

        // Tidak muncul di daftar aktif
        $all = $this->service->getAll();
        $optionalIds = array_column($all['optional'], 'id');
        $this->assertNotContains($created->id, $optionalIds);

        // Muncul di daftar diarsipkan
        $archivedList = $this->service->getArchived();
        $archivedIds = array_column($archivedList, 'id');
        $this->assertContains($created->id, $archivedIds);
    }

    /** Tidak bisa arsipkan dua kali */
    public function test_cannot_archive_already_archived_question(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Arsip Ganda Test',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);

        $this->service->archive($created->id);

        $this->expectException(\Exception::class);
        $this->service->archive($created->id);
    }

    /** Scenario 1.4-Positive-2: Berhasil me-restore pertanyaan yang diarsipkan */
    public function test_restore_archived_question_success(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Pertanyaan Untuk Restore',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);

        $this->service->archive($created->id);

        // Sekarang restore
        $restored = $this->service->restore($created->id);

        $this->assertNull($restored->deleted_at);

        // Muncul kembali di daftar aktif
        $all = $this->service->getAll();
        $optionalIds = array_column($all['optional'], 'id');
        $this->assertContains($created->id, $optionalIds);
    }

    /** Tidak bisa restore pertanyaan yang belum diarsipkan */
    public function test_cannot_restore_active_question(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Pertanyaan Aktif Restore Test',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);

        $this->expectException(\Exception::class);
        $this->service->restore($created->id);
    }

    // -----------------------------------------------------------------------
    // AC-1.5: Admin dapat melihat daftar modul yang menggunakan pertanyaan
    // -----------------------------------------------------------------------

    /** countAttachedModules mengembalikan integer >= 0 */
    public function test_count_attached_modules_returns_integer(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Pertanyaan Count Test',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);

        $count = $this->service->countAttachedModules($created->id);

        $this->assertIsInt($count);
        $this->assertGreaterThanOrEqual(0, $count);
    }

    /** Pertanyaan baru belum dipasang ke modul manapun → count = 0 */
    public function test_new_question_attached_modules_count_is_zero(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Pertanyaan Belum Dipasang',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);

        $this->assertEquals(0, $this->service->countAttachedModules($created->id));
    }

    // -----------------------------------------------------------------------
    // Additional: findById
    // -----------------------------------------------------------------------

    /** findById mengembalikan pertanyaan yang ada */
    public function test_find_by_id_returns_question(): void
    {
        $question = $this->service->findById(1);

        $this->assertInstanceOf(RatingQuestion::class, $question);
        $this->assertEquals(1, $question->id);
    }

    /** findById throw ModelNotFoundException untuk ID yang tidak ada */
    public function test_find_by_id_throws_not_found(): void
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $this->service->findById(99999);
    }

    /** findById juga dapat menemukan pertanyaan yang diarsipkan */
    public function test_find_by_id_can_find_archived_question(): void
    {
        $created = $this->service->createQuestion([
            'question' => 'Pertanyaan Arsip Find Test',
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
        ]);

        $this->service->archive($created->id);

        $found = $this->service->findById($created->id);
        $this->assertNotNull($found->deleted_at);
    }
}
