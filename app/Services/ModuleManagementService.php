<?php

namespace App\Services;

use App\Models\Module;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ModuleManagementService extends Service
{
    /**
     * Ambil data modul.
     * 
     * @param int $applicationId
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getModules(int $applicationId, int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $modules = Module::filterPage($filter)
            ->where('application_id', $applicationId)
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $modules->paginate($limit, ['*'], 'page', $page);
        }

        return $modules->get();
    }

    public static function getModuleById(int $id)
    {
        return Module::findOrFail($id);
    }

    /**
     * Buatkan modul baru.
     * 
     * @param array $data
     * @return Module
     */
    public static function createModule($data): Module
    {
        // validasi kode role tidak boleh sama.
        Validator::make($data, [
            'module_code' => [
                Rule::unique('modules')
                    ->where('application_id', $data['application_id'])
                    ->where('deleted_at', null)
            ]
        ], [
            'module_code.unique' => 'Kode Modul sudah terdaftar'
        ])->validate();

        DB::beginTransaction();

        // Buatkan modul baru.
        $module = Module::create($data);
        DB::commit();
        return $module;
    }

    /**
     * Update modul.
     * 
     * @param int $id
     * @param array $data
     * @return Module
     */
    public static function updateModule(int $id, array $data = []): Module
    {
        DB::beginTransaction();

        //Update modul.
        $module = Module::findOrFail($id);

        // validasi kode role tidak boleh sama.
        Validator::make($data, [
            'module_code' => [
                Rule::unique('modules')
                    ->where('application_id', $module->application_id)
                    ->where('deleted_at', null)
                    ->ignore($id, 'id')
            ]
        ], [
            'module_code.unique' => 'Kode Modul sudah terdaftar'
        ])->validate();

        $module->update($data);

        DB::commit();
        return $module;
    }

    /**
     * Hapus modul.
     * 
     * @param int $id
     * @return void
     */
    public static function deleteModule(int $id): void
    {
        $module = Module::findOrFail($id);

        // Cek apakah modul punya relasi dengan navigasi.
        if ($module->navigations()->count() > 0) {
            throw new \Exception('Modul tidak bisa dihapus karena sudah memiliki panduan kerja.');
        }

        $module->delete();
    }
}
