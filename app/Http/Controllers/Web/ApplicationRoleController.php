<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ApplicationRole;
use App\Services\ApplicationRoleManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ApplicationRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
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

        $list['data'] = ApplicationRoleManagementService::getApplicationRoles(
            applicationId: $activeApplication->id,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['created_at', 'desc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.apps.roles.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rules = ApplicationRole::detailRules();

        return view('pages.apps.roles.form', compact('rules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validate(
            $request,
            Arr::only(ApplicationRole::rules(), ['name', 'role_code'])
        );

        // Ambil application id dari session active application
        $data['application_id'] = session()->get('active-application')->id;

        ApplicationRoleManagementService::createApplicationRole($data);

        return redirect()->route('apps.roles.index')
            ->with('success', 'Hak akses berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = ApplicationRoleManagementService::getApplicationRoleById($id);
        $rules = ApplicationRole::detailRules();

        return view('pages.apps.roles.form', compact('rules', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $this->validate(
            $request,
            Arr::only(ApplicationRole::rules(), ['name', 'role_code'])
        );

        ApplicationRoleManagementService::updateApplicationRole($id, $data);

        return redirect()->route('apps.roles.edit', [$id])
            ->with('success', 'Hak akses berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            ApplicationRoleManagementService::deleteApplicationRole($id);

            return redirect()->route('apps.roles.index')
                ->with('success', 'Hak akses berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('apps.roles.index')
                ->with('error', $e->getMessage());
        }
    }

    private function getHeaders()
    {
        return [
            ['field' => 'name', 'label' => 'Nama Hak Akses', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'role_code', 'label' => 'Kode Hak Akses', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'created_at', 'label' => 'Tanggal Dibuat', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ],
            [
                'field' => 'updated_at', 'label' => 'Terakhir Diupdate', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ]
        ];
    }
}
