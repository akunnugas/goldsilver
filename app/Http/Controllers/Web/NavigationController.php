<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Navigation;
use App\Models\NavigationStep;
use App\Services\ModuleManagementService;
use App\Services\NavigationManagementService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class NavigationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activeApplication = session()->get('active-application');
        $moduleId = request()->query('module_id');
        $roleId = request()->query('role_id');
        $isPublished = request()->query('is_published');

        if (isset($moduleId) && !is_numeric($moduleId)) {
            $moduleId = null;
        }

        if (isset($roleId) && !is_numeric($roleId)) {
            $roleId = null;
        }

        if (isset($isPublished) && !is_numeric($isPublished)) {
            $isPublished = null;
        }

        $options = [];
        $options['modules'] = ModuleManagementService::getModules(
            applicationId: $activeApplication->id,
            sort: [['created_at', 'desc']]
        )->map(function ($module) {
            return [
                'label' => $module->name,
                'value' => $module->id,
                'selected' => (int)$module->id == (int)request()->query('module_id') ? true : false,
            ];
        })->toArray();

        $options['application_roles'] = Application::find($activeApplication->id)->applicationRoles->map(function ($role) {
            return [
                'label' => $role->name,
                'value' => $role->id,
                'selected' => (int)$role->id == (int)request()->query('role_id') ? true : false,
            ];
        })->toArray();

        $list = $this->navigationListData($moduleId, $roleId, $isPublished, $activeApplication->id);
        return view('pages.apps.navigations.index', compact('list', 'options'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activeApplication = session()->get('active-application');
        $moduleId = request()->query('module_id');

        if (!isset($moduleId)) {
            return redirect()->route('apps.navigations.index')
                ->with('error', 'Tidak ada module yang dipilih.');
        }

        $rules = Navigation::detailRules($activeApplication->id);
        $rules['modules']['value'] = ModuleManagementService::getModuleById($moduleId)?->name;
        $module = ModuleManagementService::getModuleById($moduleId);

        return view('pages.apps.navigations.form', compact('rules', 'moduleId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = Arr::only(Navigation::rules(), [
            'module_id', 'title', 'subtitle', 'file_url', 'path', 'navigation_code', 'role_keyword', 'link_knowledgebase'
        ]);

        // Rule tambahan untuk link knowledgebase
        array_push($rules['link_knowledgebase'], 'url:http,https');

        $data = $this->validate(
            $request,
            $rules
        );

        // cek jika tidak ada role keyword maka, set null
        if (!isset($data['role_keyword'])) {
            $data['role_keyword'] = null;
        } else {
            $data['role_keyword'] = json_encode($data['role_keyword']);
        }

        $data['steps'] = $request->steps;
        $data['application_roles'] = $request->application_roles;

        try {
            NavigationManagementService::createNavigation($data);
        } catch (\Exception $e) {
            return redirect()->route('apps.navigations.index', ['module_id' => $data['module_id']])
                ->with('error', $e->getMessage());
        }

        return redirect()->route('apps.navigations.index', ['module_id' => $data['module_id']])
            ->with('success', 'Panduan kerja berhasil ditambahkan.');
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
        $activeApplication = session()->get('active-application');
        $moduleId = request()->query('module_id');
        $mode = request()->query('mode');

        if (!isset($moduleId)) {
            return redirect()->route('apps.navigations.index')
                ->with('error', 'Tidak ada module yang dipilih.');
        }

        $rules = Navigation::detailRules($activeApplication->id);
        $data = NavigationManagementService::getNavigationById($id);
        $stepData = NavigationStep::where('navigation_id', $id)
            ->orderBy('order', 'asc')
            ->get();

        return view('pages.apps.navigations.form', compact('rules', 'data', 'moduleId', 'stepData', 'mode'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = Arr::only(Navigation::rules(), [
            'module_id', 'title', 'subtitle', 'file_url', 'path', 'navigation_code', 'role_keyword', 'link_knowledgebase'
        ]);

        // Rule tambahan untuk link knowledgebase
        array_push($rules['link_knowledgebase'], 'url:http,https');

        // Rule tambahan untuk link video tutorial
        array_push($rules['file_url'], 'url:http,https');

        $data = $this->validate(
            $request,
            $rules,
            [
                'link_knowledgebase.url' => 'Link knowledgebase harus berupa url yang valid.',
                'file_url.url' => 'Link video tutorial harus berupa url yang valid.',
            ]
        );

        // cek jika tidak ada role keyword maka, set null
        if (!isset($data['role_keyword'])) {
            $data['role_keyword'] = null;
        } else {
            $data['role_keyword'] = json_encode($data['role_keyword']);
        }

        $data['steps'] = $request->steps;
        $data['application_roles'] = $request->application_roles;

        try {
            NavigationManagementService::updateNavigation($id, $data);
        } catch (\Exception $e) {
            return redirect()->route('apps.navigations.edit', [$id, 'module_id' => $data['module_id']])
                ->with('error', $e->getMessage());
        }

        return redirect()->route('apps.navigations.edit', [$id, 'module_id' => $data['module_id']])
            ->with('success', 'Panduan kerja berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, Request $request)
    {
        $moduleId = $request->query('module_id');

        if (!isset($moduleId)) {
            throw new ModelNotFoundException();
        }

        try {
            NavigationManagementService::deleteNavigation($id);

            return redirect()->route('apps.navigations.index', ['module_id' => $moduleId])
                ->with('success', 'Panduan kerja berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('apps.navigations.index', ['module_id' => $moduleId])
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Publish the specified resource from storage.
     * 
     * @param string $id
     * @param Request $request
     * @throws ModelNotFoundException
     * @throws \Exception
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(string $id, Request $request)
    {
        $moduleId = $request->module_id;

        if (!isset($moduleId)) {
            throw new ModelNotFoundException();
        }

        try {
            NavigationManagementService::publish($id);

            return redirect()->route('apps.navigations.edit', [$id, 'module_id' => $moduleId])
                ->with('success', 'Panduan kerja berhasil dipublish.');
        } catch (\Exception $e) {
            return redirect()->route('apps.navigations.index', ['module_id' => $moduleId])
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Unpublish the specified resource from storage.
     * 
     * @param string $id
     * @param Request $request
     * @throws ModelNotFoundException
     * @throws \Exception
     * @return \Illuminate\Http\RedirectResponse
     */
    public function unpublish(string $id, Request $request)
    {
        $moduleId = $request->module_id;

        if (!isset($moduleId)) {
            throw new ModelNotFoundException();
        }

        try {
            NavigationManagementService::unpublish($id);

            return redirect()->route('apps.navigations.edit', [$id, 'module_id' => $moduleId])
                ->with('success', 'Panduan kerja berhasil diunpublish.');
        } catch (\Exception $e) {
            return redirect()->route('apps.navigations.index', ['module_id' => $moduleId])
                ->with('error', $e->getMessage());
        }
    }

    private function navigationListData(int|null $moduleId = null, int|null $roleId, int|null $isPublished, int $applicationId)
    {
        // Sementara limitnya 1000 karena belum ada kebutuhan pagination
        $limit = 1000;

        $list = [];
        $list['search'] = request()->query('search');
        $list['search-key'] = request()->query('search-key');
        $list['moduleId'] = $moduleId;
        $list['roleId'] = $roleId;
        $list['is_published'] = $isPublished;

        if (isset($list['search']) && isset($list['search-key'])) {
            $filter = [
                ['key' => [$list['search-key']], 'value' => $list['search']],
            ];
        } else {
            $getAllHeaderFilter = $this->getHeaders();
            $keys = array_map(function ($item) {
                // check jika ada relation maka tidak perlu di filter
                if (isset($item['relation'])) {
                    return null;
                }
                return $item['field'];
            }, $getAllHeaderFilter);
            $keys = array_values(array_filter($keys));
            $filter = [
                ['key' => $keys, 'value' => $list['search']]
            ];
        }

        $list['data'] = NavigationManagementService::getNavigations(
            moduleId: $moduleId,
            applicationId: $applicationId,
            roleId: $roleId,
            isPublished: $isPublished,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['navigations.order', 'asc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return $list;
    }

    public function postSort(Request $request)
    {
        $data = $request->input('navigations');

        NavigationManagementService::saveSortNavigation($data);

        return redirect()->back();
    }

    private function getHeaders()
    {
        return [
            [
                'field' => 'order', 'label' => '', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.sortable', 'is_draggable' => true
            ],
            ['field' => 'navigation_code', 'label' => 'Kode Panduan', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'title', 'label' => 'Judul Panduan', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'is_published', 'label' => 'Status Panduan', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.navigation-status'
            ],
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
