<?php

namespace App\Http\Controllers\Web;

use App\Helpers\CMS;
use App\Http\Controllers\Controller;
use App\Services\ApplicationClientManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    protected $cms;


    public function __construct()
    {
        $this->cms = new CMS();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cmsServices = $this->cms->getServices();

        $activeApplication = session()->get('active-application');
        $limit = 10;

        $list = [];
        $list['search'] = request()->query('search');
        $list['search-key'] = request()->query('search-key');

        if (isset($list['search']) && isset($list['search-key'])) {
            $filter = [
                ['key' => [$list['search-key']], 'value' => $list['search']],
            ];
        } else {
            $getAllHeaderFilter = $this->getHeaders();
            $keys = array_map(function ($item) {
                return $item['field'];
            }, $getAllHeaderFilter);
            $filter = [
                ['key' => $keys, 'value' => $list['search']]
            ];
        }

        $list['data'] = ApplicationClientManagementService::getApplicationClients(
            applicationId: $activeApplication->id,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['name', 'asc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();
        $list['clients'] = $cmsServices;

        return view('pages.apps.clients.index', compact('list'));
    }

    public function sync(Request $request)
    {
        try {
            // validate
            $data = $request->validate([
                'service' => 'required',
            ], [
                'service.required' => 'Gagal sinkronisasi klien, servis sinkronisasi CMS untuk aplikasi ini belum disetting.',
            ]);

            // Sinkronisasi data klien.
            ApplicationClientManagementService::sync($data['service']);

            return redirect()->back()->with('success', 'Data klien berhasil disinkronisasi.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Set klien aktif. Jika klien aktif maka navigasi akan ditampilkan.
     */
    public function setActiveNavigation(string $id)
    {
        ApplicationClientManagementService::setActiveNavigation($id);

        return redirect()->back()->with('success', 'Navigasi klien berhasil diaktifkan.');
    }

    /**
     * Set klien tidak aktif. Jika klien tidak aktif maka navigasi tidak akan ditampilkan.
     */
    public function setInactiveNavigation(string $id)
    {
        ApplicationClientManagementService::setInactiveNavigation($id);

        return redirect()->back()->with('success', 'Navigasi klien berhasil dinonaktifkan.');
    }

    /**
     * Set rating enabled untuk module tertentu pada client
     */
    public function setModuleRatingEnabled(Request $request, string $id)
    {
        $request->validate([
            'module_code' => 'required|string',
        ]);

        ApplicationClientManagementService::setModuleRatingEnabled(
            (int) $id,
            $request->module_code,
            true
        );

        return redirect()->back()->with('success', 'Rating modul berhasil diaktifkan.');
    }

    /**
     * Set rating disabled untuk module tertentu pada client
     */
    public function setModuleRatingDisabled(Request $request, string $id)
    {
        $request->validate([
            'module_code' => 'required|string',
        ]);

        ApplicationClientManagementService::setModuleRatingDisabled(
            (int) $id,
            $request->module_code
        );

        return redirect()->back()->with('success', 'Rating modul berhasil dinonaktifkan.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $this->cms->{$cmsServices['siakad']['function']}();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $activeApplication = session()->get('active-application');
        $service = new ApplicationClientManagementService();
        $client = $service->getApplicationClientById($id);

        $clientUsers = $service->getClientUsers($id, $activeApplication->id);

        // Ambil semua modules dari application
        $modules = $activeApplication->modules()->get();
        
        // Ambil rating settings untuk client ini
        $ratingSettings = ApplicationClientManagementService::getModuleRatingSettings($id);

        // Ambil total user yang menggunakan navigasi menu.
        $client->total_navigation_users = $clientUsers->count();

        // list  tabel user
        $limit = 10;

        $list = [];
        $list['search'] = request()->query('search');
        $list['search-key'] = request()->query('search-key');

        $getAllHeaderFilter = $this->getUserClientHeaders();
        $keys = array_map(function ($item) {
            return 'application_users.' . $item['field'];
        }, $getAllHeaderFilter);

        // Hapus parameter kode role terselesaikan dari filter
        unset($keys[2]);

        // Hapus parameter total navigasi terselesaikan dari filter
        unset($keys[4]);
        $keys = array_values($keys);
        $filter = [
            ['key' => $keys, 'value' => $list['search']]
        ];

        $list['data'] = $service->getClientUsers(
            clientId: $id,
            applicationId: $activeApplication->id,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['application_users.name', 'asc']],
            withNavigationDone: true
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getUserClientHeaders();

        return view('pages.apps.clients.show', compact('client', 'list', 'modules', 'ratingSettings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function getHeaders()
    {
        return [
            ['field' => 'code', 'label' => 'Kode Klien', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'name', 'label' => 'Nama Klien', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'pic_of_cs', 'label' => 'Nama PIC', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'is_active', 'label' => 'Status Panduan Kerja', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.active-status'
            ],
            [
                'field' => 'updated_at', 'label' => 'Terakhir Diupdate', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ]
        ];
    }

    private function getUserClientHeaders()
    {
        return [
            ['field' => 'reference_code', 'label' => 'ID Referensi', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'name', 'label' => 'Nama', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'role_code', 'label' => 'Kode Role', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'email', 'label' => 'Email', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'navigation_done_total', 'label' => 'Panduan Kerja Selesai', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'updated_at', 'label' => 'Terakhir Diupdate', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ]
        ];
    }
}
