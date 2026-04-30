<?php

namespace App\Services;

use App\Models\ApplicationRolesNavigation;
use App\Models\Module;
use App\Models\Navigation;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class NavigationManagementService extends Service
{
    /**
     * Ambil data navigasi.
     * 
     * @param int $applicationId
     * @param int $moduleId
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getNavigations(
        int $applicationId,
        int|null $moduleId = null,
        int|null $roleId = null,
        int|null $isPublished = null,
        int|null $page = null,
        int|null $limit = null,
        array $filter = [],
        array $sort = []
    ): mixed {
        // Ambil module dulu.
        $module = Module::with('navigations')
            ->where('id', $moduleId)
            ->where('application_id', $applicationId)
            ->first();

        // Ambil navigasi dari module.
        $navigations = $module?->navigations()
            ->filterPage($filter)
            ->when(
                isset($moduleId) && isset($roleId),
                fn ($query) => $query->whereHas('applicationRolesNavigations', function ($query) use ($roleId) {
                    $query->whereHas('applicationRole', function ($query) use ($roleId) {
                        $query->where('id', $roleId);
                    });
                })
            )
            ->when(
                isset($moduleId) && isset($isPublished),
                fn ($query) => $query->where('is_published', (bool) $isPublished)
            )
            ->sortPage($sort);

        // Jika module tidak ditemukan maka, return array kosong.
        if (!isset($navigations)) {
            $navigations = Module::with('navigations')
                ->where('id', 0);
        }

        if (isset($page) && isset($limit)) {
            return $navigations->paginate($limit, ['*'], 'page', $page);
        }

        return $navigations->get();
    }

    public static function getNavigationById(int $id)
    {
        $navigation = Navigation::findOrFail($id);
        if (isset($navigation->role_keyword)) {
            $navigation->role_keyword = json_decode($navigation->role_keyword);
        }
        return $navigation;
    }

    /**
     * Buatkan navigasi baru.
     * 
     * @param array $data
     * @return Navigation
     */
    public static function createNavigation($data): Navigation
    {
        DB::beginTransaction();

        // Jika kode navigasi tidak ada maka generate kode navigasi.
        if (!isset($data['navigation_code'])) {
            $data['navigation_code'] = Str::random(12);
        }

        // validasi kode navigasi tidak boleh sama.
        Validator::make($data, [
            'navigation_code' => [
                'required',
                Rule::unique('navigations')
                    ->where('module_id', $data['module_id'])
                    ->where('navigation_code', $data['navigation_code'])
            ]
        ], [
            'navigation_code.unique' => 'Kode panduan kerja sudah digunakan.'
        ])->validate();

        // Cari order terakhir sesuai modul
        $lastOrder = Navigation::where('module_id', $data['module_id'])->max('order');
        $data['order'] = $lastOrder + 1;
        $data['is_published'] = false;

        // Buatkan navigasi baru.
        $navigation = Navigation::create($data);

        // Buat data steps jika ada.
        if (isset($data['steps'])) {
            $data['steps'] = array_values($data['steps']);
            foreach ($data['steps'] as $k => $step) {
                if (!isset($step['id'])) {
                    $navigation->navigationSteps()->create([
                        'navigation_id' => $navigation->id,
                        'name' => $step['name'] ?? null,
                        'description' => $step['description'] ?? null,
                        'path' => $step['path'] ?? null,
                        'order' => $k + 1,
                    ]);
                }
            }
        }

        if (isset($data['application_roles'])) {
            $navigation_roles = array_map(function ($item) use ($navigation) {
                return [
                    'navigation_id' => $navigation->id,
                    'application_role_id' => $item,
                ];
            }, $data['application_roles']);

            // jika tidak ada maka buatkan data baru.
            foreach ($navigation_roles as $item) {
                ApplicationRolesNavigation::withTrashed()->firstOrCreate($item, $item);
            }
        }

        DB::commit();
        return $navigation;
    }

    /**
     * Update navigasi.
     * 
     * @param int $id
     * @param array $data
     * @return Navigation
     */
    public static function updateNavigation(int $id, array $data): Navigation
    {
        $navigation = Navigation::findOrFail($id);

        // Jika kode navigasi tidak ada maka generate kode navigasi.
        if (!isset($data['navigation_code'])) {
            $data['navigation_code'] = Str::random(12);
        }

        // validasi kode navigasi tidak boleh sama.
        Validator::make($data, [
            'navigation_code' => [
                'required',
                Rule::unique('navigations')
                    ->where('module_id', $data['module_id'])
                    ->where('navigation_code', $data['navigation_code'])
                    ->ignore($navigation->id, 'id')
            ]
        ], [
            'navigation_code.unique' => 'Kode panduan kerja sudah digunakan.'
        ])->validate();

        // Update semua data steps jika ada
        if (isset($data['steps'])) {
            $data['steps'] = array_values($data['steps']);
            foreach ($data['steps'] as $k => $step) {
                if (!isset($step['id'])) {
                    $navigation->navigationSteps()->create([
                        'navigation_id' => $navigation->id,
                        'name' => $step['name'] ?? null,
                        'description' => $step['description'] ?? null,
                        'path' => $step['path'] ?? null,
                        'order' => $k + 1,
                    ]);
                } else {
                    $navigation->navigationSteps()->updateOrCreate(
                        ['id' => $step['id']],
                        [
                            'navigation_id' => $navigation->id,
                            'name' => $step['name'] ?? null,
                            'description' => $step['description'] ?? null,
                            'path' => $step['path'] ?? null,
                            'order' => $k + 1,
                        ]
                    );
                }
            }

            $navigation->navigationSteps()->whereNotIn('id', array_column($data['steps'], 'id'))->delete();
        } else {
            // Jika tidak ada data steps maka hapus semua data steps.
            $navigation->navigationSteps()->delete();
        }

        $navigation->update($data);

        $data['application_roles'] = array_map(function ($item) {
            return (int) $item;
        }, $data['application_roles'] ?? []);

        // Update roles
        $navigation_roles = array_map(function ($item) use ($navigation) {
            return [
                'navigation_id' => $navigation->id,
                'application_role_id' => $item,
            ];
        }, $data['application_roles']);

        // Jika ada maka restore data yang ada.
        $navigation->applicationRolesNavigations()->withTrashed()
            ->whereIn('application_role_id', $data['application_roles'])
            ->restore();

        // jika tidak ada maka soft delete data yang ada.
        $navigation->applicationRolesNavigations()->withTrashed()
            ->whereNotIn('application_role_id', $data['application_roles'])
            ->delete();

        // jika tidak ada maka buatkan data baru.
        foreach ($navigation_roles as $item) {
            ApplicationRolesNavigation::withTrashed()->firstOrCreate($item, $item);
        }

        return $navigation;
    }

    /**
     * Hapus navigasi.
     * 
     * @param int $id
     * @return void
     */
    public static function deleteNavigation(int $id): void
    {
        $module = Navigation::findOrFail($id);

        // Cek apakah navigasi sudah dipublish.
        if ($module->is_published) {
            throw new \Exception('Panduan kerja tidak bisa dihapus karena sudah dipublish.');
        }
        // Cek apakah navigasi sudah memiliki tahapan panduan kerja. 
        else if ($module->navigationSteps()->count() > 0) {
            throw new \Exception('Panduan kerja tidak bisa dihapus karena sudah memiliki data tahapan.');
        }

        $module->delete();
    }

    /**
     * Publish navigasi.
     * 
     * @param int $id
     * @return Navigation
     */
    public static function publish(int $id): Navigation
    {
        $navigation = Navigation::findOrFail($id);
        $navigation->update(['is_published' => true]);
        return $navigation;
    }

    /**
     * Unpublish navigasi.
     * 
     * @param int $id
     * @return Navigation
     */
    public static function unpublish(int $id): Navigation
    {
        $navigation = Navigation::findOrFail($id);
        $navigation->update(['is_published' => false]);
        return $navigation;
    }

    /**
     * Simpan urutan navigasi.
     * 
     * @param array $data
     * @return void
     */
    public static function saveSortNavigation($data): void
    {
        DB::beginTransaction();

        $navigations = [];
        foreach ($data as $k => $v) {
            $navigation = Navigation::find($v['id']);
            $navigation->update(['order' => $v['order']]);
        }

        DB::commit();
    }
}
