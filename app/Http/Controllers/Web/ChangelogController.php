<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ChangelogDetail;
use App\Models\Knowledgebase\Changelog;
use App\Services\ChangelogManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class ChangelogController extends Controller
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
            // Hanya field yang ada di tabel changelogs (exclude kolom relasi seperti author)
            $keys = array_values(array_map(
                function ($item) {
                    return $item['field'];
                },
                array_filter($getAllHeaderFilter, function ($item) {
                    return empty($item['relation']);
                })
            ));

            $search = trim((string) ($list['search'] ?? ''));
            $filter = $search !== ''
                ? [['key' => $keys, 'value' => $list['search']]]
                : [];
        }

        $list['data'] = ChangelogManagementService::getChangelogs(
            applicationId: $activeApplication->id,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['created_at', 'desc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.apps.changelogs.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activeApplication = session()->get('active-application');

        $rules = Changelog::detailRules();
        $detailRules = ChangelogDetail::detailRules($activeApplication->id);

        return view('pages.apps.changelogs.form', compact('rules', 'detailRules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = $this->getChangelogValidationRules();

        $data = $this->validate($request, $rules);

        // content wysiwyg
        $data['description'] = $request->input("content");

        // Ambil application id dari session active application
        $data['application_id'] = session()->get('active-application')->id;

        // Ambil created by berdasarkan user login
        $data['created_by'] = auth()->user()->id;

        // Ambil updated by berdasarkan user login
        $data['updated_by'] = auth()->user()->id;

        $data['details'] = $request->input('details', []);

        // Upload gambar overview (simpan path relatif ke storage)
        try {
            if ($request->hasFile('image_overview')) {
                $data['image_overview'] = $this->storeOverviewImage($request->file('image_overview'));
            } else {
                $data['image_overview'] = null;
            }
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput($request->except('image_overview'))
                ->withErrors(['image_overview' => 'Gagal mengunggah gambar: ' . $e->getMessage()]);
        }

        ChangelogManagementService::createChangelog($data);

        return redirect()->route('apps.changelogs.index')
            ->with('success', 'Changelog berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $activeApplication = session()->get('active-application');

        $rules = Changelog::detailRules();
        $data = ChangelogManagementService::getChangelogById($id);
        $detailRules = ChangelogDetail::detailRules($activeApplication->id);
        $detailData = $data->changelogDetails->sortBy('sort_order')->values()->map(function ($d) {
            return [
                'id' => $d->id,
                'module_id' => $d->module_id,
                'role_ids' => $d->role_ids ?? [],
                'title' => $d->title,
                'type' => $d->type,
                'sort_order' => $d->sort_order,
                'description' => $d->description,
            ];
        })->toArray();

        return view('pages.apps.changelogs.form', compact('rules', 'data', 'detailRules', 'detailData'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = $this->getChangelogValidationRules();

        $data = $this->validate($request, $rules);

        // content wysiwyg
        $data['description'] = $request->input("content");

        // Ambil application id dari session active application
        $data['application_id'] = session()->get('active-application')->id;

        // Ambil updated by berdasarkan user login
        $data['updated_by'] = auth()->user()->id;

        $data['details'] = $request->input('details', []);

        // Upload gambar overview: hanya update bila ada file baru
        try {
            if ($request->hasFile('image_overview')) {
                $existing = ChangelogManagementService::getChangelogById($id);
                if ($existing->image_overview) {
                    $this->deleteOverviewImage($existing->image_overview);
                }
                $data['image_overview'] = $this->storeOverviewImage($request->file('image_overview'));
            } else {
                unset($data['image_overview']);
            }
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput($request->except('image_overview'))
                ->withErrors(['image_overview' => 'Gagal mengunggah gambar: ' . $e->getMessage()]);
        }

        ChangelogManagementService::updateChangelog($id, $data);

        return redirect()->route('apps.changelogs.edit', [$id])
            ->with('success', 'Changelog berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            ChangelogManagementService::deleteChangelog($id);

            return redirect()->route('apps.changelogs.index')
                ->with('success', 'Changelog berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('apps.changelogs.index')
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
        try {
            ChangelogManagementService::publish($id);

            return redirect()->route('apps.changelogs.edit', [$id])
                ->with('success', 'Changelog berhasil dipublish.');
        } catch (\Exception $e) {
            return redirect()->route('apps.changelogs.edit', [$id])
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
        try {
            ChangelogManagementService::unpublish($id);

            return redirect()->route('apps.changelogs.edit', [$id])
                ->with('success', 'Changelog berhasil diunpublish.');
        } catch (\Exception $e) {
            return redirect()->route('apps.changelogs.edit', [$id])
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Rules validasi form changelog (image_overview sebagai file upload).
     */
    private function getChangelogValidationRules(): array
    {
        $rules = Arr::only(Changelog::rules(), ['version', 'release_date', 'description', 'platform', 'severity', 'locale']);
        if (isset($rules['slug'][0])) {
            unset($rules['slug'][0]);
        }
        $rules['image_overview'] = [
            'nullable',
            'file',
            'mimes:jpeg,jpg,png,gif,webp,bmp',
            'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/bmp',
            'max:2048',
        ];

        return $rules;
    }

    /**
     * Simpan file gambar overview ke storage, kembalikan full URL untuk disimpan di DB.
     */
    private function storeOverviewImage(\Illuminate\Http\UploadedFile $file): string
    {
        $folder = 'changelogs';
        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $name = Str::random(20) . '-' . time() . '.' . $ext;

        Storage::disk('public')->makeDirectory($folder);
        Storage::disk('public')->putFileAs($folder, $file, $name);

        $relativePath = $folder . '/' . $name;

        return asset('storage/' . $relativePath);
    }

    /**
     * Hapus file gambar overview dari storage.
     * Menerima full URL atau path relatif (changelogs/xxx.ext).
     */
    private function deleteOverviewImage(?string $pathOrUrl): void
    {
        if (! $pathOrUrl) {
            return;
        }

        $relativePath = $pathOrUrl;
        if (str_starts_with($pathOrUrl, 'http')) {
            // Ekstrak path relatif dari URL: .../storage/changelogs/xxx -> changelogs/xxx
            $pathOrUrl = parse_url($pathOrUrl, PHP_URL_PATH);
            if ($pathOrUrl && str_contains($pathOrUrl, '/storage/')) {
                $relativePath = substr($pathOrUrl, strpos($pathOrUrl, '/storage/') + strlen('/storage/'));
            } else {
                return;
            }
        }

        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }

    private function getHeaders()
    {
        return [
            ['field' => 'version', 'label' => 'Versi', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'platform', 'label' => 'Platform', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'release_date', 'label' => 'Tanggal Rilis', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'severity', 'label' => 'Severity', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'name', 'relation' => 'author', 'label' => 'Dibuat Oleh', 'sortable' => false, 'td' => ['class' => 'cell-double']],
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
