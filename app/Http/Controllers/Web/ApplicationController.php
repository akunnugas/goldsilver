<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Services\ApplicationManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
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

        $list['data'] = ApplicationManagementService::getApplications(
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['created_at', 'desc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.panel.applications.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rules = Application::detailRules();

        return view('pages.panel.applications.form', compact('rules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validate(
            $request,
            Arr::only(Application::rules(), ['name', 'cms_sync_service'])
        );

        $data['logo'] = $request->file('logo');

        if (isset($request->application_secret)) {
            $data['application_secret'] = $request->application_secret;
        }

        ApplicationManagementService::createApplication($data);

        return redirect()->route('panel.applications.index')
            ->with('success', 'Aplikasi berhasil ditambahkan.');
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
        $rules = Application::detailRules();
        $data = ApplicationManagementService::getApplicationById($id);

        return view('pages.panel.applications.form', compact('rules', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $this->validate(
            $request,
            Arr::map(
                Arr::only(Application::rules(), ['name', 'application_secret', 'cms_sync_service']),
                // Semua field rules diambil kecuali instance unique yang ada di array key 2
                fn ($item) => Arr::except($item, [2])
            )
        );

        $data['logo'] = $request->file('logo');

        ApplicationManagementService::updateApplication($id, $data);

        return redirect()->route('panel.applications.edit', [$id])
            ->with('success', 'Aplikasi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            ApplicationManagementService::deleteApplication($id);

            return redirect()->route('panel.applications.index')
                ->with('success', 'Aplikasi berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('panel.applications.index')
                ->with('error', $e->getMessage());
        }
    }

    private function getHeaders()
    {
        return [
            ['field' => 'application_id', 'label' => 'ID Aplikasi', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'name', 'label' => 'Nama Aplikasi', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'application_secret', 'label' => 'JWT Secret', 'sortable' => false, 'td' => ['class' => 'cell-double']],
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
