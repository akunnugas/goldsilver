<?php

namespace App\Services;

use App\Models\RatingQuestion;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

/**
 * Service untuk Manajemen Pertanyaan Rating.
 *
 * Aturan bisnis:
 * - Pertanyaan Wajib (is_mandatory=true): read-only, tidak bisa diedit/diarsipkan.
 * - Pertanyaan Opsional (is_mandatory=false): dapat dibuat, diedit, diarsipkan (soft delete), di-restore.
 * - label pertanyaan opsional harus unik di antara yang aktif.
 * - scale_max harus antara 5–10 untuk pertanyaan opsional.
 */
class RatingQuestionManagementService extends Service
{
    /**
     * Ambil semua pertanyaan aktif (wajib + opsional, belum diarsipkan).
     */
    public function getAll(): array
    {
        $mandatory = RatingQuestion::mandatory()
            ->active()
            ->orderBy('position_order')
            ->get();

        $optional = RatingQuestion::optional()
            ->active()
            ->orderBy('position_order')
            ->orderBy('id')
            ->get();

        return [
            'mandatory' => $mandatory->values()->toArray(),
            'optional' => $optional->values()->toArray(),
        ];
    }

    /**
     * Ambil semua pertanyaan opsional yang diarsipkan.
     */
    public function getArchived(): array
    {
        return RatingQuestion::optional()
            ->archived()
            ->orderByDesc('deleted_at')
            ->get()
            ->values()
            ->toArray();
    }

    /**
     * Ambil detail satu pertanyaan (wajib maupun opsional, termasuk yang diarsipkan).
     */
    public function findById(int $id): RatingQuestion
    {
        $question = RatingQuestion::withTrashed()->find($id);

        if (!$question) {
            throw new ModelNotFoundException("Pertanyaan dengan ID {$id} tidak ditemukan.");
        }

        return $question;
    }

    /**
     * Buat pertanyaan opsional baru.
     *
     * @throws ValidationException
     */
    public function createQuestion(array $data): RatingQuestion
    {
        $this->validateOptionalData($data);

        $actor = $this->auth['username'] ?? null;

        return RatingQuestion::create([
            'question' => $data['question'],
            'question_description' => $data['question_description'] ?? null,
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => (int) $data['scale_max'],
            'label_min' => $data['label_min'],
            'label_max' => $data['label_max'],
            'question_type' => 'optional',
            'position_order' => RatingQuestion::optional()->active()->max('position_order') + 1,
            'created_by' => $actor,
            'updated_by' => $actor,
        ]);
    }

    /**
     * Edit pertanyaan opsional.
     *
     * @throws ValidationException
     * @throws \Exception
     */
    public function update(int $id, array $data): RatingQuestion
    {
        $question = $this->findById($id);

        if ($question->is_mandatory) {
            throw new \Exception('Pertanyaan wajib tidak dapat diedit.', 403);
        }

        if ($question->trashed()) {
            throw new \Exception('Pertanyaan yang diarsipkan tidak dapat diedit.', 422);
        }

        $this->validateOptionalData($data, $id);

        $actor = $this->auth['username'] ?? null;

        $question->update([
            'question' => $data['question'],
            'question_description' => $data['question_description'] ?? null,
            'scale_max' => (int) $data['scale_max'],
            'label_min' => $data['label_min'],
            'label_max' => $data['label_max'],
            'updated_by' => $actor,
        ]);

        $question->refresh();
        return $question;
    }

    /**
     * Arsipkan (soft delete) pertanyaan opsional.
     *
     * @throws \Exception
     */
    public function archive(int $id): RatingQuestion
    {
        $question = $this->findById($id);

        if ($question->is_mandatory) {
            throw new \Exception('Pertanyaan wajib tidak dapat diarsipkan.', 403);
        }

        if ($question->trashed()) {
            throw new \Exception('Pertanyaan sudah diarsipkan.', 422);
        }

        $actor = $this->auth['username'] ?? null;

        $question->deleted_by = $actor;
        $question->save();
        $question->delete(); // soft delete

        $question->refresh();
        return $question;
    }

    /**
     * Restore pertanyaan opsional yang diarsipkan.
     *
     * @throws \Exception
     */
    public function restore(int $id): RatingQuestion
    {
        $question = RatingQuestion::withTrashed()->find($id);

        if (!$question) {
            throw new ModelNotFoundException("Pertanyaan dengan ID {$id} tidak ditemukan.");
        }

        if ($question->is_mandatory) {
            throw new \Exception('Pertanyaan wajib tidak perlu di-restore.', 403);
        }

        if (!$question->trashed()) {
            throw new \Exception('Pertanyaan belum diarsipkan.', 422);
        }

        $actor = $this->auth['username'] ?? null;

        $question->restore();
        $question->deleted_by = null;
        $question->updated_by = $actor;
        $question->save();

        $question->refresh();
        return $question;
    }

    /**
     * Hitung jumlah modul yang menggunakan pertanyaan ini.
     * Dihitung dari rating_group_role yang menyertakan question id ini di question_default_ids atau question_override_ids.
     */
    public function countAttachedModules(int $questionId): int
    {
        return \App\Models\RatingGroupRole::where(function ($query) use ($questionId) {
            $query->whereRaw("? = ANY(question_default_ids)", [$questionId])
                ->orWhereRaw("? = ANY(question_override_ids)", [$questionId]);
        })->count();
    }

    // ---- Private Helpers ----

    /**
     * Validasi data untuk pembuatan/edit pertanyaan opsional.
     *
     * @throws ValidationException
     */
    private function validateOptionalData(array $data, ?int $excludeId = null): void
    {
        // Cek field wajib
        $errors = [];

        if (empty($data['question'])) {
            $errors['question'][] = 'Label pertanyaan wajib diisi.';
        } elseif (mb_strlen($data['question']) > 255) {
            $errors['question'][] = 'Label pertanyaan maksimal 255 karakter.';
        }

        if (!empty($data['question'])) {
            $duplicate = RatingQuestion::optional()
                ->active()
                ->where('question', $data['question'])
                ->when($excludeId !== null, fn($q) => $q->where('id', '!=', $excludeId))
                ->exists();

            if ($duplicate) {
                $errors['question'][] = 'Label pertanyaan sudah digunakan.';
            }
        }

        if (empty($data['scale_max'])) {
            $errors['scale_max'][] = 'Skala maksimal wajib diisi.';
        } elseif (!is_numeric($data['scale_max']) || (int) $data['scale_max'] < 5 || (int) $data['scale_max'] > 10) {
            $errors['scale_max'][] = 'Skala maksimal harus dalam rentang 5 hingga 10.';
        }

        if (empty($data['label_min'])) {
            $errors['label_min'][] = 'Label minimum wajib diisi.';
        } elseif (mb_strlen($data['label_min']) > 100) {
            $errors['label_min'][] = 'Label minimum maksimal 100 karakter.';
        }

        if (empty($data['label_max'])) {
            $errors['label_max'][] = 'Label maksimum wajib diisi.';
        } elseif (mb_strlen($data['label_max']) > 100) {
            $errors['label_max'][] = 'Label maksimum maksimal 100 karakter.';
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }
}
