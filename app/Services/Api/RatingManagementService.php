<?php

namespace App\Services\Api;

use App\Models\NavModuleRating;
use App\Services\ApplicationClientManagementService;
use Illuminate\Support\Facades\DB;

class RatingManagementService
{
    protected $auth;

    public function __construct($auth)
    {
        $this->auth = $auth;
    }

    public static function create($auth)
    {
        return new self($auth);
    }

    /**
     * Cek apakah user sudah pernah rating untuk module tertentu
     */
    public function getRatingStatus(string $moduleCode): array
    {
        $clientId = $this->auth['user']->client_id;
        $userEmail = $this->auth['user']->email;

        $rating = NavModuleRating::where('client_id', $clientId)
            ->where('user_email', $userEmail)
            ->where('module_code', $moduleCode)
            ->first();

        $isRatingEnabled = ApplicationClientManagementService::getModuleRatingSetting($clientId, $moduleCode);
        // can_re_rate = true jika sudah pernah rating dan terakhir update >= 1 hari yang lalu
        $canReRate = $rating !== null && $rating->updated_at->diffInDays(now()) >= 1;

        return [
            'has_rated' => $rating !== null,
            'is_rating_enabled' => $isRatingEnabled ? true : false,
            'can_re_rate' => $canReRate,
            'rating' => $rating ? [
                'id' => $rating->id,
                'module_code' => $rating->module_code,
                'rating_fitur' => $rating->rating_fitur,
                'rating_kemudahan' => $rating->rating_kemudahan,
                'rating_kenyamanan' => $rating->rating_kenyamanan,
                'feedback' => $rating->feedback,
                'created_at' => $rating->created_at->toIso8601String(),
                'updated_at' => $rating->updated_at->toIso8601String(),
            ] : null,
        ];
    }

    /**
     * Simpan rating baru (feedback opsional)
     */
    public function createRating(
        string $moduleCode,
        int $ratingFitur,
        int $ratingKemudahan,
        int $ratingKenyamanan,
        ?string $feedback = null
    ): NavModuleRating {
        $clientId = $this->auth['user']->client_id;
        $userEmail = $this->auth['user']->email;

        // Cek apakah rating enabled untuk tenant dan module ini
        $isRatingEnabled = ApplicationClientManagementService::getModuleRatingSetting(
            $clientId,
            $moduleCode
        );

        if (!$isRatingEnabled) {
            throw new \Exception('Rating is disabled for this tenant and module', 403);
        }

        // Cek apakah rating sudah ada (untuk return 409)
        $existing = NavModuleRating::where('client_id', $clientId)
            ->where('user_email', $userEmail)
            ->where('module_code', $moduleCode)
            ->first();

        if ($existing) {
            throw new \Exception('Rating already exists', 409);
        }

        $user = $this->auth['user'];

        $data = [
            'client_id' => $clientId,
            'user_name' => $user->name ?? null,
            'user_email' => $user->email ?? null,
            'module_code' => $moduleCode,
            'rating_fitur' => $ratingFitur,
            'rating_kemudahan' => $ratingKemudahan,
            'rating_kenyamanan' => $ratingKenyamanan,
        ];

        if ($feedback !== null && trim($feedback) !== '') {
            $data['feedback'] = trim($feedback);
        }

        return NavModuleRating::create($data);
    }

    /**
     * Update rating yang sudah ada (re-rating). Hanya boleh jika can_re_rate (cooldown >= 1 hari).
     */
    public function updateRating(
        int $id,
        int $ratingFitur,
        int $ratingKemudahan,
        int $ratingKenyamanan,
        ?string $feedback = null
    ): NavModuleRating {
        $clientId = $this->auth['user']->client_id;
        $userEmail = $this->auth['user']->email;

        $rating = NavModuleRating::where('id', $id)
            ->where('client_id', $clientId)
            ->where('user_email', $userEmail)
            ->firstOrFail();

        $isRatingEnabled = ApplicationClientManagementService::getModuleRatingSetting(
            $clientId,
            $rating->module_code
        );
        if (!$isRatingEnabled) {
            throw new \Exception('Rating is disabled for this tenant and module', 403);
        }

        // Cooldown: hanya boleh update jika terakhir di-update >= 1 hari
        if ($rating->updated_at->diffInDays(now()) < 1) {
            throw new \Exception('Re-rating is allowed after 1 day from last rating', 429);
        }

        $data = [
            'rating_fitur' => $ratingFitur,
            'rating_kemudahan' => $ratingKemudahan,
            'rating_kenyamanan' => $ratingKenyamanan,
        ];
        if ($feedback !== null && trim($feedback) !== '') {
            $data['feedback'] = trim($feedback);
        } elseif ($feedback !== null) {
            $data['feedback'] = null;
        }

        $rating->update($data);
        return $rating->fresh();
    }
}
