<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Api\ApiController;
use App\Services\RatingQualityReportService;
use Illuminate\Http\Request;

class RatingQualityController extends ApiController
{
    /**
     * Data agregasi rating untuk dashboard: rata-rata per dimensi, jumlah responden.
     * Filter: application_id (wajib), module_code (opsional), client_id (opsional).
     */
    public function index(Request $request)
    {
        $request->validate([
            'application_id' => 'required|integer|exists:applications,id',
            'module_code' => 'nullable|string|max:155',
            'client_id' => 'nullable|integer',
        ]);

        $applicationId = (int) $request->query('application_id');
        $moduleCode = $request->query('module_code');
        $clientId = $request->query('client_id');
        if ($clientId !== null && $clientId !== '') {
            $clientId = (int) $clientId;
        } else {
            $clientId = null;
        }

        $report = RatingQualityReportService::getAggregatedReport($applicationId, $moduleCode, $clientId);

        $this->data = [
            'data' => $report,
            'meta' => [
                'application_id' => $applicationId,
                'filter' => [
                    'module_code' => $moduleCode,
                    'client_id' => $clientId,
                ],
                'total_rows' => count($report),
            ],
        ];
        $this->message = 'Rating quality report retrieved successfully';

        return $this->getJsonResponse();
    }
}
