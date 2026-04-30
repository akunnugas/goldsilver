<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ApplicationClientManagementService;
use App\Services\ApplicationUserManagementService;
use Illuminate\Http\Request;

class ApplicationUserController extends Controller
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
        $list['client-key'] = request()->query('client-key');

        if (isset($list['search']) && isset($list['search-key'])) {
            $filter = [
                ['key' => [$list['search-key']], 'value' => $list['search']],
            ];
        } else {
            $getAllHeaderFilter = $this->getHeaders();
            $keys = array_map(function ($item) {
                if (isset($item['relation'])) {
                    return null;
                }

                return $item['field'];
            }, $getAllHeaderFilter);
            $keys = array_values(array_filter($keys));
            unset($keys[count($keys) - 2]); // hapus field act_total
            $keys = array_values(array_filter($keys));
            $filter = [
                ['key' => $keys, 'value' => $list['search']]
            ];
        }

        $list['clients'] = ApplicationClientManagementService::getApplicationClients(
            applicationId: $activeApplication['id'],
        );

        $list['clients'] = $list['clients']->map(function ($item) {
            return [
                'value' => $item->id,
                'label' => $item->code . ' - ' . $item->name
            ];
        })->toArray();

        $list['data'] = ApplicationUserManagementService::getApplicationUsers(
            applicationId: $activeApplication['id'],
            clientId: (int) $list['client-key'] ? (int) $list['client-key'] : null,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['application_users.created_at', 'desc']]
        );

        foreach ($list['data'] as $item) {
            $item->act_total = $item->userLogs->count();
        }

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.apps.application-users.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
        //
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
            ['field' => 'reference_code', 'label' => 'ID Referensi', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'name', 'relation' => 'client', 'label' => 'Asal Klien', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'name', 'label' => 'Nama', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'email', 'label' => 'Email', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'act_total', 'label' => 'Aksi Pengguna', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.log-cell'
            ],
            [
                'field' => 'updated_at', 'label' => 'Terakhir Diupdate', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ]
        ];
    }
}
