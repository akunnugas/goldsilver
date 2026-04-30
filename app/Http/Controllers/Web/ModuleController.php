<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Services\ModuleManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ModuleController extends Controller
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

        $list['data'] = ModuleManagementService::getModules(
            applicationId: $activeApplication->id,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['created_at', 'desc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.apps.modules.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rules = Module::detailRules();

        return view('pages.apps.modules.form', compact('rules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = Arr::only(Module::rules(), ['name', 'module_code', 'base_path']);

        // Penambahan rules base_path harus Uri Component
        array_push($rules['base_path'], 'regex:/^\/[a-z0-9\-\/]+$/i');

        $data = $this->validate(
            $request,
            $rules,
            [
                'base_path.regex' => 'Lokasi halaman harus diawali dengan / dan hanya boleh mengandung huruf, angka, dan tanda -'
            ]
        );

        // Ambil application id dari session active application
        $data['application_id'] = session()->get('active-application')->id;

        ModuleManagementService::createModule($data);

        return redirect()->route('apps.modules.index')
            ->with('success', 'Modul berhasil ditambahkan.');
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
        $rules = Module::detailRules();
        $data = ModuleManagementService::getModuleById($id);

        return view('pages.apps.modules.form', compact('rules', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = Arr::only(Module::rules(), ['name', 'module_code', 'base_path']);

        // Penambahan rules base_path harus Uri Component
        array_push($rules['base_path'], 'regex:/^\/[a-z0-9\-\/]+$/i');

        $data = $this->validate(
            $request,
            $rules,
            [
                'base_path.regex' => 'Lokasi halaman harus diawali dengan / dan hanya boleh mengandung huruf, angka, dan tanda -'
            ]
        );

        ModuleManagementService::updateModule($id, $data);

        return redirect()->route('apps.modules.edit', [$id])
            ->with('success', 'Modul berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            ModuleManagementService::deleteModule($id);

            return redirect()->route('apps.modules.index')
                ->with('success', 'Modul berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('apps.modules.index')
                ->with('error', $e->getMessage());
        }
    }

    private function getHeaders()
    {
        return [
            ['field' => 'name', 'label' => 'Nama Modul', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'module_code', 'label' => 'Kode Modul', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'base_path', 'label' => 'Lokasi Halaman', 'sortable' => false, 'td' => ['class' => 'cell-double']],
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
