<?php

namespace App\Services;

use App\Models\NavModuleRating;
use Illuminate\Support\Facades\DB;

class RatingQualityReportService
{
    /**
     * Agregasi rating per modul + tenant (scope aplikasi).
     * Filter opsional: module_code, client_id.
     *
     * @return array<int, object{module_code: string, module_name: string|null, client_id: int, client_name: string, avg_rating_fitur: float, avg_rating_kemudahan: float, avg_rating_kenyamanan: float, jumlah_responden: int}>
     */
    public static function getAggregatedReport(
        int $applicationId,
        ?string $moduleCode = null,
        ?int $clientId = null
    ): array {
        $query = NavModuleRating::query()
            ->select([
                'nav_module_ratings.module_code',
                DB::raw('MAX(modules.name) AS module_name'),
                'application_clients.id AS client_id',
                'application_clients.name AS client_name',
                DB::raw('ROUND(AVG(nav_module_ratings.rating_fitur), 2) AS avg_rating_fitur'),
                DB::raw('ROUND(AVG(nav_module_ratings.rating_kemudahan), 2) AS avg_rating_kemudahan'),
                DB::raw('ROUND(AVG(nav_module_ratings.rating_kenyamanan), 2) AS avg_rating_kenyamanan'),
                DB::raw('COUNT(*) AS jumlah_responden'),
            ])
            ->join('application_clients', 'application_clients.id', '=', 'nav_module_ratings.client_id')
            ->leftJoin('modules', function ($join) use ($applicationId) {
                $join->on('modules.module_code', '=', 'nav_module_ratings.module_code')
                    ->where('modules.application_id', '=', $applicationId);
            })
            ->where('application_clients.application_id', $applicationId)
            ->groupBy('nav_module_ratings.module_code', 'application_clients.id', 'application_clients.name');

        if ($moduleCode !== null && $moduleCode !== '') {
            $query->where('nav_module_ratings.module_code', $moduleCode);
        }
        if ($clientId !== null) {
            $query->where('nav_module_ratings.client_id', $clientId);
        }

        $results = $query->orderBy('nav_module_ratings.module_code')->orderBy('application_clients.name')->get();

        return $results->map(function ($row) {
            return (object) [
                'module_code' => $row->module_code,
                'module_name' => $row->module_name,
                'client_id' => (int) $row->client_id,
                'client_name' => $row->client_name,
                'avg_rating_fitur' => (float) $row->avg_rating_fitur,
                'avg_rating_kemudahan' => (float) $row->avg_rating_kemudahan,
                'avg_rating_kenyamanan' => (float) $row->avg_rating_kenyamanan,
                'jumlah_responden' => (int) $row->jumlah_responden,
            ];
        })->values()->all();
    }
}
