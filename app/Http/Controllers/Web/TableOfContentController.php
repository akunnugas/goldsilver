<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Knowledgebase\TableOfContent;
use App\Services\ArticleManagementService;
use App\Services\TableOfContentManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class TableOfContentController extends Controller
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

        $list['data'] = TableOfContentManagementService::getRootTableOfContents(
            applicationId: $activeApplication->id,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['descendant', 'asc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.apps.table-of-contents.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rules = TableOfContent::detailRules();

        return view('pages.apps.table-of-contents.form', compact('rules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = Arr::only(TableOfContent::rules(), [
            'title', 'description'
        ]);

        $data = $this->validate($request, $rules);
        $data['children'] = $request->children;

        // Ambil application id dari session active application
        $data['application_id'] = session()->get('active-application')->id;

        // Ambil created by berdasarkan user login
        $data['created_by'] = auth()->user()->id;

        // Ambil updated by berdasarkan user login
        $data['updated_by'] = auth()->user()->id;

        $tableOfContent = TableOfContentManagementService::createTableOfContentWithDescendant($data);

        return redirect()->route('apps.table-of-contents.edit', [$tableOfContent->id])
            ->with('success', 'Daftar isi berhasil ditambahkan.');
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

        $rules = TableOfContent::detailRules();
        $data = TableOfContentManagementService::getTableOfContentWithDescendants($id);
        $data->articles = ArticleManagementService::getArticles(applicationId: $activeApplication->id)
            ->map(function ($data) {
                return [
                    'value' => $data->id,
                    'label' => $data->title
                ];
            })->toArray();

        return view('pages.apps.table-of-contents.form', compact('rules', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = Arr::only(TableOfContent::rules(), [
            'title', 'description'
        ]);

        $data = $this->validate($request, $rules);
        $data['children'] = $request->children;

        // Ambil application id dari session active application
        $data['application_id'] = session()->get('active-application')->id;

        // Ambil created by berdasarkan user login
        $data['created_by'] = auth()->user()->id;

        // Ambil updated by berdasarkan user login
        $data['updated_by'] = auth()->user()->id;

        TableOfContentManagementService::updateTableOfContentWithDescendant($id, $data);

        return redirect()->back()
            ->with('success', 'Daftar isi berhasil diperbarui.');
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
            [
                'field' => 'descendant', 'label' => '', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.sortable', 'is_draggable' => true
            ],
            ['field' => 'title', 'label' => 'Nama Daftar Isi', 'sortable' => false, 'td' => ['class' => 'cell-double']],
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
