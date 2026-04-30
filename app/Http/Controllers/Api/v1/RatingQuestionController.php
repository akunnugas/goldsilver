<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Api\ApiController;
use App\Services\RatingQuestionManagementService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Controller Manajemen Pertanyaan Rating.
 *
 * Endpoint Admin Sevima:
 * - GET    /v1/admin/rating-questions          → daftar aktif (wajib + opsional)
 * - GET    /v1/admin/rating-questions/archived → daftar diarsipkan
 * - GET    /v1/admin/rating-questions/{id}     → detail
 * - POST   /v1/admin/rating-questions          → tambah opsional
 * - PUT    /v1/admin/rating-questions/{id}     → edit opsional
 * - DELETE /v1/admin/rating-questions/{id}     → arsipkan opsional
 * - PUT    /v1/admin/rating-questions/{id}/restore → restore opsional
 */
class RatingQuestionController extends ApiController
{
    /**
     * Daftar semua pertanyaan aktif (wajib + opsional).
     */
    public function index(Request $request)
    {
        $service = RatingQuestionManagementService::create($this->auth());
        $data = $service->getAll();

        // Tambahkan attached_modules_count ke setiap pertanyaan
        foreach (['mandatory', 'optional'] as $group) {
            $data[$group] = array_map(function ($item) use ($service) {
                $item['attached_modules_count'] = $service->countAttachedModules($item['id']);
                return $item;
            }, $data[$group]);
        }

        $this->data = $data;
        $this->message = 'Rating questions retrieved successfully';
        return $this->getJsonResponse();
    }

    /**
     * Daftar pertanyaan opsional yang diarsipkan.
     */
    public function archived(Request $request)
    {
        $service = RatingQuestionManagementService::create($this->auth());
        $questions = $service->getArchived();

        $questions = array_map(function ($item) use ($service) {
            $item['attached_modules_count'] = $service->countAttachedModules($item['id']);
            return $item;
        }, $questions);

        $this->data = $questions;
        $this->message = 'Archived rating questions retrieved successfully';
        return $this->getJsonResponse();
    }

    /**
     * Detail satu pertanyaan.
     */
    public function show(Request $request, int $id)
    {
        try {
            $service = RatingQuestionManagementService::create($this->auth());
            $question = $service->findById($id);

            $this->data = array_merge($question->toArray(), [
                'attached_modules_count' => $service->countAttachedModules($id),
            ]);
            $this->message = 'Rating question retrieved successfully';
            return $this->getJsonResponse();
        } catch (ModelNotFoundException $e) {
            $this->statusCode = 404;
            $this->message = $e->getMessage();
            return $this->getJsonResponse();
        }
    }

    /**
     * Tambah pertanyaan opsional baru.
     */
    public function store(Request $request)
    {
        try {
            $service = RatingQuestionManagementService::create($this->auth());
            $question = $service->createQuestion($request->only([
                'question',
                'question_description',
                'scale_max',
                'label_min',
                'label_max',
            ]));

            $this->data = $question->toArray();
            $this->message = 'Pertanyaan opsional berhasil ditambahkan';
            $this->statusCode = 201;
            return $this->getJsonResponse();
        } catch (ValidationException $e) {
            $this->statusCode = 422;
            $this->message = $e->getMessage();
            $this->data = $e->errors();
            return $this->getJsonResponse();
        }
    }

    /**
     * Edit pertanyaan opsional.
     */
    public function update(Request $request, int $id)
    {
        try {
            $service = RatingQuestionManagementService::create($this->auth());
            $question = $service->update($id, $request->only([
                'question',
                'question_description',
                'scale_max',
                'label_min',
                'label_max',
            ]));

            $this->data = $question->toArray();
            $this->message = 'Pertanyaan berhasil diperbarui';
            return $this->getJsonResponse();
        } catch (ModelNotFoundException $e) {
            $this->statusCode = 404;
            $this->message = $e->getMessage();
            return $this->getJsonResponse();
        } catch (ValidationException $e) {
            $this->statusCode = 422;
            $this->message = $e->getMessage();
            $this->data = $e->errors();
            return $this->getJsonResponse();
        } catch (\Exception $e) {
            $this->statusCode = $e->getCode() ?: 400;
            $this->message = $e->getMessage();
            return $this->getJsonResponse();
        }
    }

    /**
     * Arsipkan (soft delete) pertanyaan opsional.
     */
    public function destroy(Request $request, int $id)
    {
        try {
            $service = RatingQuestionManagementService::create($this->auth());
            $question = $service->archive($id);

            $this->data = $question->toArray();
            $this->message = 'Pertanyaan berhasil diarsipkan';
            return $this->getJsonResponse();
        } catch (ModelNotFoundException $e) {
            $this->statusCode = 404;
            $this->message = $e->getMessage();
            return $this->getJsonResponse();
        } catch (\Exception $e) {
            $this->statusCode = $e->getCode() ?: 400;
            $this->message = $e->getMessage();
            return $this->getJsonResponse();
        }
    }

    /**
     * Restore pertanyaan opsional yang diarsipkan.
     */
    public function restore(Request $request, int $id)
    {
        try {
            $service = RatingQuestionManagementService::create($this->auth());
            $question = $service->restore($id);

            $this->data = $question->toArray();
            $this->message = 'Pertanyaan berhasil di-restore';
            return $this->getJsonResponse();
        } catch (ModelNotFoundException $e) {
            $this->statusCode = 404;
            $this->message = $e->getMessage();
            return $this->getJsonResponse();
        } catch (\Exception $e) {
            $this->statusCode = $e->getCode() ?: 400;
            $this->message = $e->getMessage();
            return $this->getJsonResponse();
        }
    }
}
