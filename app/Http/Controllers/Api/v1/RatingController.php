<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Api\ApiController;
use App\Services\Api\RatingManagementService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class RatingController extends ApiController
{
    /**
     * Cek status rating user untuk module tertentu
     */
    public function getRatingStatus(Request $request)
    {
        $this->validate($request, [
            'module_code' => 'required|string',
        ]);

        $service = RatingManagementService::create($this->auth());
        $this->data = $service->getRatingStatus($request->module_code);
        $this->message = 'Rating status retrieved successfully';

        return $this->getJsonResponse();
    }

    /**
     * Simpan rating baru (feedback opsional)
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'module_code' => 'required|string',
            'rating_fitur' => 'required|integer|min:1|max:5',
            'rating_kemudahan' => 'required|integer|min:1|max:5',
            'rating_kenyamanan' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:2000',
        ]);

        try {
            $service = RatingManagementService::create($this->auth());

            $rating = $service->createRating(
                $request->module_code,
                $request->rating_fitur,
                $request->rating_kemudahan,
                $request->rating_kenyamanan,
                $request->input('feedback')
            );

            $this->data = [
                'id' => $rating->id,
                'module_code' => $rating->module_code,
                'rating_fitur' => $rating->rating_fitur,
                'rating_kemudahan' => $rating->rating_kemudahan,
                'rating_kenyamanan' => $rating->rating_kenyamanan,
                'created_at' => $rating->created_at->toIso8601String(),
            ];
            $this->message = 'Rating created successfully';
            $this->statusCode = 201;

            return $this->getJsonResponse();
        } catch (\Exception $e) {
            // Handle duplicate (409) atau disabled (403)
            if ($e->getCode() === 409) {
                $this->statusCode = 409;
                $this->message = 'You have already rated this module.';
                return $this->getJsonResponse();
            }
            
            if ($e->getCode() === 403) {
                $this->statusCode = 403;
                $this->message = 'Rating is disabled for this tenant.';
                return $this->getJsonResponse();
            }

            // Re-throw untuk error lainnya (akan ditangani oleh Laravel)
            throw $e;
        }
    }

    /**
     * Update rating (re-rating). Hanya boleh jika cooldown >= 1 hari sejak rating terakhir.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'rating_fitur' => 'required|integer|min:1|max:5',
            'rating_kemudahan' => 'required|integer|min:1|max:5',
            'rating_kenyamanan' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:2000',
        ]);

        try {
            $service = RatingManagementService::create($this->auth());
            $rating = $service->updateRating(
                (int) $id,
                $request->rating_fitur,
                $request->rating_kemudahan,
                $request->rating_kenyamanan,
                $request->input('feedback')
            );

            $this->data = [
                'id' => $rating->id,
                'module_code' => $rating->module_code,
                'rating_fitur' => $rating->rating_fitur,
                'rating_kemudahan' => $rating->rating_kemudahan,
                'rating_kenyamanan' => $rating->rating_kenyamanan,
                'created_at' => $rating->created_at->toIso8601String(),
                'updated_at' => $rating->updated_at->toIso8601String(),
            ];
            $this->message = 'Rating updated successfully';

            return $this->getJsonResponse();
        } catch (ModelNotFoundException $e) {
            $this->statusCode = 404;
            $this->message = 'Rating not found.';
            return $this->getJsonResponse();
        } catch (\Exception $e) {
            if ($e->getCode() === 429) {
                $this->statusCode = 429;
                $this->message = 'You can update your rating after 1 day from your last rating.';
                return $this->getJsonResponse();
            }
            if ($e->getCode() === 403) {
                $this->statusCode = 403;
                $this->message = 'Rating is disabled for this tenant.';
                return $this->getJsonResponse();
            }
            throw $e;
        }
    }
}
