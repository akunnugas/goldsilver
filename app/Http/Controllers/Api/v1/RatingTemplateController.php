<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Api\ApiController;
use App\Services\RatingTemplateManagementService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Controller Manajemen Template Role Rating.
 *
 * Endpoint Admin Sevima:
 * - GET    /v1/admin/rating-templates          → daftar template per role
 * - PUT    /v1/admin/rating-templates/{role}   → edit template (tambah/hapus opsional)
 */
class RatingTemplateController extends ApiController
{
    /**
     * Daftar template pertanyaan untuk semua role.
     */
    public function index(Request $request)
    {
        $service = RatingTemplateManagementService::create($this->auth());
        $data = $service->getAllTemplates();

        $this->data = $data;
        $this->message = 'Rating templates retrieved successfully';
        return $this->getJsonResponse();
    }

    /**
     * Edit template role (hanya update pertanyaan opsional).
     */
    public function update(Request $request, string $roleCode)
    {
        try {
            $service = RatingTemplateManagementService::create($this->auth());
            
            $optionalQuestionIds = $request->input('optional_question_ids', []);
            
            if (!is_array($optionalQuestionIds)) {
                throw ValidationException::withMessages(['optional_question_ids' => 'Format optional_question_ids tidak valid.']);
            }

            $template = $service->updateTemplate($roleCode, $optionalQuestionIds);

            $this->data = $template->toArray();
            $this->message = 'Template berhasil diperbarui';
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
}
