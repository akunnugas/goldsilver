<?php

namespace Tests\Model;

use App\Models\RatingQuestion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/**
 * Model Test RatingQuestion.
 *
 * Menggunakan DatabaseTransactions agar tidak drop data yang sudah ada.
 */
class RatingQuestionModelTest extends TestCase
{
    use DatabaseTransactions, WithFaker;

    // -----------------------------------------------------------------------
    // Valid inputs
    // -----------------------------------------------------------------------

    public function test_create_valid_optional_question(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Kecepatan Respon Sistem Test ' . uniqid(),
            'question_description' => 'Seberapa cepat sistem merespons?',
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 7,
            'label_min' => 'Sangat Lambat',
            'label_max' => 'Sangat Cepat',
            'question_type' => 'optional',
            'position_order' => 99,
        ]);

        $this->assertDatabaseHas('rating_question', [
            'id' => $question->id,
            'is_mandatory' => false,
            'scale_max' => 7,
        ]);
    }

    public function test_create_valid_optional_question_scale_5(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Kelengkapan Fitur Test ' . uniqid(),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Sangat Tidak Lengkap',
            'label_max' => 'Sangat Lengkap',
            'question_type' => 'optional',
            'position_order' => 100,
        ]);

        $this->assertDatabaseHas('rating_question', [
            'id' => $question->id,
            'scale_max' => 5,
        ]);
    }

    public function test_create_valid_mandatory_question(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Test Pertanyaan Wajib ' . uniqid(),
            'is_mandatory' => true,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Sangat Sulit',
            'label_max' => 'Sangat Mudah',
            'question_type' => 'mandatory',
            'position_order' => 1,
        ]);

        $this->assertDatabaseHas('rating_question', [
            'id' => $question->id,
            'is_mandatory' => true,
        ]);
    }

    // -----------------------------------------------------------------------
    // Invalid inputs — model validation
    // -----------------------------------------------------------------------

    public function test_create_fails_when_question_is_null(): void
    {
        $this->expectException(ValidationException::class);

        RatingQuestion::create([
            'question' => null,
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);
    }

    public function test_create_fails_when_question_exceeds_max_length(): void
    {
        $this->expectException(ValidationException::class);

        RatingQuestion::create([
            'question' => str_repeat('x', 256),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);
    }

    public function test_create_fails_when_scale_min_is_null(): void
    {
        $this->expectException(ValidationException::class);

        RatingQuestion::create([
            'question' => 'Test Scale Min Null ' . uniqid(),
            'is_mandatory' => false,
            'scale_min' => null,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);
    }

    public function test_create_fails_when_scale_max_is_null(): void
    {
        $this->expectException(ValidationException::class);

        RatingQuestion::create([
            'question' => 'Test Scale Max Null ' . uniqid(),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => null,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);
    }

    // -----------------------------------------------------------------------
    // Soft delete behavior
    // -----------------------------------------------------------------------

    public function test_soft_delete_question(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Pertanyaan Soft Delete ' . uniqid(),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);

        $question->delete();

        $this->assertSoftDeleted('rating_question', ['id' => $question->id]);
    }

    public function test_restore_soft_deleted_question(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Pertanyaan Restore ' . uniqid(),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);

        $question->delete();
        $question->restore();

        $this->assertDatabaseHas('rating_question', [
            'id' => $question->id,
            'deleted_at' => null,
        ]);
    }

    // -----------------------------------------------------------------------
    // Scope behavior
    // -----------------------------------------------------------------------

    public function test_active_scope_excludes_soft_deleted(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Scope Active Test ' . uniqid(),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);

        $question->delete();

        $found = RatingQuestion::optional()->active()->find($question->id);
        $this->assertNull($found);
    }

    public function test_archived_scope_returns_soft_deleted(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Scope Archived Test ' . uniqid(),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);

        $question->delete();

        $found = RatingQuestion::optional()->archived()->find($question->id);
        $this->assertNotNull($found);
    }

    public function test_mandatory_scope(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Mandatory Scope Test ' . uniqid(),
            'is_mandatory' => true,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'mandatory',
            'position_order' => 1,
        ]);

        $found = RatingQuestion::mandatory()->find($question->id);
        $this->assertNotNull($found);
        $this->assertTrue((bool) $found->is_mandatory);
    }

    public function test_optional_scope(): void
    {
        $question = RatingQuestion::create([
            'question' => 'Optional Scope Test ' . uniqid(),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'question_type' => 'optional',
            'position_order' => 1,
        ]);

        $found = RatingQuestion::optional()->find($question->id);
        $this->assertNotNull($found);
        $this->assertFalse((bool) $found->is_mandatory);
    }
}
