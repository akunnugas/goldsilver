<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\NavModuleRating;
use App\Services\ApplicationClientManagementService;
use App\Services\RatingQualityReportService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class RatingController extends Controller
{
    /**
     * Daftar klien (sama seperti clients index), link Detail ke pengaturan rating per klien.
     */
    public function index()
    {
        $activeApplication = session()->get('active-application');
        $limit = 10;

        $list = [];
        $list['search'] = request()->query('search');
        $list['search-key'] = request()->query('search-key');

        $getAllHeaderFilter = $this->getHeaders();
        $keys = array_map(fn($item) => $item['field'], $getAllHeaderFilter);
        $filter = [['key' => $keys, 'value' => $list['search']]];

        $list['data'] = ApplicationClientManagementService::getApplicationClients(
            applicationId: $activeApplication->id,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['name', 'asc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.apps.ratings.index', compact('list'));
    }

    /**
     * Detail rating per klien: konfigurasi modul + tabel pengguna yang sudah memberi rating.
     */
    public function show(string $id)
    {
        $activeApplication = session()->get('active-application');
        $client = ApplicationClientManagementService::getApplicationClientById($id);

        if ((int) $client->application_id !== (int) $activeApplication->id) {
            abort(404);
        }

        $modules = $activeApplication->modules()->get();
        $ratingSettings = ApplicationClientManagementService::getModuleRatingSettings($id);

        $limit = 10;
        $list = [];
        $list['search'] = request()->query('search');
        $list['search-key'] = request()->query('search-key');

        $query = NavModuleRating::where('client_id', $id)
            ->newQuery();

        if (!empty(trim($list['search'] ?? ''))) {
            $search = trim($list['search']);
            $query->where(function ($q) use ($search) {
                $q->where('module_code', 'like', '%' . $search . '%')
                    ->orWhere('user_name', 'like', '%' . $search . '%')
                    ->orWhere('user_email', 'like', '%' . $search . '%');
            });
        }

        $list['data'] = $query->orderBy('created_at', 'desc')
            ->paginate($limit, ['*'], 'page', request()->query('page') ?? 1);

        $list['limit'] = $limit;
        $list['header'] = $this->getRatingHeaders();

        return view('pages.apps.ratings.show', compact('client', 'list', 'modules', 'ratingSettings'));
    }

    /**
     * Monitoring kualitas modul berdasarkan rating: rata-rata per dimensi, jumlah responden.
     * Filter: search (teks), modul (module_code), tenant (client_id).
     */
    public function qualityIndex(Request $request)
    {
        $activeApplication = session()->get('active-application');
        $search = $request->query('search');
        $moduleCode = $request->query('module');
        $clientId = $request->query('tenant') !== null && $request->query('tenant') !== ''
            ? (int) $request->query('tenant')
            : null;

        $report = RatingQualityReportService::getAggregatedReport(
            $activeApplication->id,
            $moduleCode ?: null,
            $clientId
        );

        $reportArray = array_map(function ($row) {
            return [
                'client_id' => (int) $row->client_id,
                'module_display' => $row->module_name ?? $row->module_code,
                'client_name' => $row->client_name,
                'avg_rating_fitur' => number_format($row->avg_rating_fitur, 2),
                'avg_rating_kemudahan' => number_format($row->avg_rating_kemudahan, 2),
                'avg_rating_kenyamanan' => number_format($row->avg_rating_kenyamanan, 2),
                'jumlah_responden' => $row->jumlah_responden,
            ];
        }, $report);

        if (!empty(trim($search ?? ''))) {
            $searchLower = mb_strtolower(trim($search));
            $reportArray = array_values(array_filter($reportArray, function ($row) use ($searchLower) {
                return str_contains(mb_strtolower($row['module_display']), $searchLower)
                    || str_contains(mb_strtolower($row['client_name']), $searchLower);
            }));
        }

        $modules = $activeApplication->modules()->orderBy('name')->get();
        $filterModules = [['value' => '', 'label' => 'Semua modul']];
        foreach ($modules as $m) {
            $filterModules[] = [
                'value' => $m->module_code,
                'label' => $m->name . ' (' . $m->module_code . ')',
            ];
        }

        $clients = ApplicationClientManagementService::getApplicationClients(
            applicationId: $activeApplication->id
        );
        $filterTenants = [['value' => '', 'label' => 'Semua Klien']];
        foreach ($clients as $c) {
            $filterTenants[] = [
                'value' => (string) $c->id,
                'label' => ($c->code ?? '') . ($c->code && $c->name ? ' - ' : '') . $c->name,
            ];
        }

        $total = count($reportArray);
        $perPage = $total ?: 1;
        $list = [];
        $list['data'] = new LengthAwarePaginator(
            $reportArray,
            $total,
            $perPage,
            1,
            ['path' => $request->url(), 'pageName' => 'page']
        );
        $list['data']->appends($request->only(['search', 'module', 'tenant']));
        $list['header'] = $this->getRatingQualityHeaders();
        $list['limit'] = $perPage;
        $list['total'] = $total;
        $list['search'] = $search;
        $list['module'] = $moduleCode;
        $list['tenant'] = $clientId !== null ? (string) $clientId : '';

        $threshold = 3.0;
        $totalResponden = 0;
        $avgSkorTotal = 0.0;
        $lowScoreCount = 0;
        $uniqueModules = [];
        foreach ($reportArray as $row) {
            $totalResponden += (int) $row['jumlah_responden'];
            $rowAvg = ((float) $row['avg_rating_fitur'] + (float) $row['avg_rating_kemudahan'] + (float) $row['avg_rating_kenyamanan']) / 3;
            $avgSkorTotal += $rowAvg;
            if ($rowAvg < $threshold) {
                $lowScoreCount++;
            }
            $uniqueModules[$row['module_display']] = true;
        }
        $summary = [
            'total_modul' => count($uniqueModules),
            'total_responden' => $totalResponden,
            'avg_skor' => $total > 0 ? number_format($avgSkorTotal / $total, 2) : '0.00',
            'low_score_count' => $lowScoreCount,
            'threshold' => $threshold,
        ];

        return view('pages.apps.rating-quality.index', compact('list', 'filterModules', 'filterTenants', 'summary'));
    }

    /**
     * Halaman grafik kualitas modul per modul. Filter: tenant (client_id).
     */
    public function qualityChart(Request $request)
    {
        $activeApplication = session()->get('active-application');
        $clientId = $request->query('tenant') !== null && $request->query('tenant') !== ''
            ? (int) $request->query('tenant')
            : null;

        $report = RatingQualityReportService::getAggregatedReport(
            $activeApplication->id,
            null,
            $clientId
        );

        $reportArray = array_map(function ($row) {
            return [
                'module_display' => $row->module_name ?? $row->module_code,
                'client_name' => $row->client_name,
                'avg_rating_fitur' => (float) $row->avg_rating_fitur,
                'avg_rating_kemudahan' => (float) $row->avg_rating_kemudahan,
                'avg_rating_kenyamanan' => (float) $row->avg_rating_kenyamanan,
                'jumlah_responden' => $row->jumlah_responden,
            ];
        }, $report);

        $clients = ApplicationClientManagementService::getApplicationClients(
            applicationId: $activeApplication->id
        );
        $filterTenants = [['value' => '', 'label' => 'Semua Klien']];
        foreach ($clients as $c) {
            $filterTenants[] = [
                'value' => (string) $c->id,
                'label' => ($c->code ?? '') . ($c->code && $c->name ? ' - ' : '') . $c->name,
            ];
        }

        $tenantValue = $clientId !== null ? (string) $clientId : '';

        // Kelompokkan data per modul untuk kebutuhan grafik bar.
        // Menggunakan rata-rata tertimbang berdasarkan jumlah responden per tenant.
        $groupedByModule = [];
        foreach ($reportArray as $row) {
            $moduleKey = $row['module_display'];
            $respondentCount = (int) $row['jumlah_responden'];

            if (!isset($groupedByModule[$moduleKey])) {
                $groupedByModule[$moduleKey] = [
                    'module_display' => $moduleKey,
                    'total_responden' => 0,
                    'sum_fitur' => 0.0,
                    'sum_kemudahan' => 0.0,
                    'sum_kenyamanan' => 0.0,
                ];
            }

            $groupedByModule[$moduleKey]['total_responden'] += $respondentCount;
            $groupedByModule[$moduleKey]['sum_fitur'] += $row['avg_rating_fitur'] * $respondentCount;
            $groupedByModule[$moduleKey]['sum_kemudahan'] += $row['avg_rating_kemudahan'] * $respondentCount;
            $groupedByModule[$moduleKey]['sum_kenyamanan'] += $row['avg_rating_kenyamanan'] * $respondentCount;
        }

        $chartLabels = [];
        $chartAvgFitur = [];
        $chartAvgKemudahan = [];
        $chartAvgKenyamanan = [];
        $chartRespondents = [];

        foreach ($groupedByModule as $moduleData) {
            if ($moduleData['total_responden'] <= 0) {
                continue;
            }

            $chartLabels[] = $moduleData['module_display'];
            $chartAvgFitur[] = round($moduleData['sum_fitur'] / $moduleData['total_responden'], 2);
            $chartAvgKemudahan[] = round($moduleData['sum_kemudahan'] / $moduleData['total_responden'], 2);
            $chartAvgKenyamanan[] = round($moduleData['sum_kenyamanan'] / $moduleData['total_responden'], 2);
            $chartRespondents[] = $moduleData['total_responden'];
        }

        $chart = [
            'labels' => $chartLabels,
            'respondents' => $chartRespondents,
            'datasets' => [
                [
                    'label' => 'Rata-rata Fitur',
                    'data' => $chartAvgFitur,
                ],
                [
                    'label' => 'Rata-rata Kemudahan',
                    'data' => $chartAvgKemudahan,
                ],
                [
                    'label' => 'Rata-rata Kenyamanan',
                    'data' => $chartAvgKenyamanan,
                ],
            ],
        ];

        return view('pages.apps.rating-quality.chart', compact('chart', 'filterTenants', 'tenantValue'));
    }

    private function getRatingQualityHeaders(): array
    {
        return [
            ['field' => 'module_display', 'label' => 'Modul', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'client_name', 'label' => 'Tenant', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'avg_rating_fitur', 'label' => 'Rata-rata Fitur', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'avg_rating_kemudahan', 'label' => 'Rata-rata Kemudahan', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'avg_rating_kenyamanan', 'label' => 'Rata-rata Kenyamanan', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'jumlah_responden', 'label' => 'Jumlah Responden', 'sortable' => false, 'td' => ['class' => 'cell-double']],
        ];
    }

    private function getHeaders(): array
    {
        return [
            ['field' => 'code', 'label' => 'Kode Klien', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'name', 'label' => 'Nama Klien', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'pic_of_cs', 'label' => 'Nama PIC', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'updated_at',
                'label' => 'Terakhir Diupdate',
                'sortable' => false,
                'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date',
            ],
        ];
    }

    private function getRatingHeaders(): array
    {
        return [
            ['field' => 'user_name', 'label' => 'Nama Pengguna', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'user_email', 'label' => 'Email', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'module_code', 'label' => 'Modul', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'rating_fitur', 'label' => 'Rating Fitur', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'rating_kemudahan', 'label' => 'Rating Kemudahan', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'rating_kenyamanan', 'label' => 'Rating Kenyamanan', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'created_at',
                'label' => 'Tanggal',
                'sortable' => false,
                'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date',
            ],
        ];
    }
}
