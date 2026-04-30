<?php

namespace App\Services;

use App\Models\ApplicationRole;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ApplicationRoleManagementService extends Service
{
    /**
     * Ambil data role aplikasi.
     * 
     * @param int $applicationId
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getApplicationRoles(int $applicationId, int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $applicationRoles = ApplicationRole::filterPage($filter)
            ->where('application_id', $applicationId)
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $applicationRoles->paginate($limit, ['*'], 'page', $page);
        }

        return $applicationRoles->get();
    }

    public static function getApplicationRoleById(int $id)
    {
        return ApplicationRole::findOrFail($id);
    }

    /**
     * Buatkan hak akses baru.
     * 
     * @param array $data
     * @return ApplicationRole
     */
    public static function createApplicationRole($data): ApplicationRole
    {
        // validasi kode role tidak boleh sama.
        Validator::make($data, [
            'role_code' => [
                Rule::unique('application_roles')
                    ->where('application_id', $data['application_id'])
                    ->where('deleted_at', null)
            ]
        ], [
            'role_code.unique' => 'Kode role sudah terdaftar'
        ])->validate();

        DB::beginTransaction();

        // Buatkan hak akses baru.
        $applicationRole = ApplicationRole::create($data);
        DB::commit();
        return $applicationRole;
    }

    /**
     * Update hak akses.
     * 
     * @param int $id
     * @param array $data
     * @return ApplicationRole
     */
    public static function updateApplicationRole(int $id, array $data = []): ApplicationRole
    {
        DB::beginTransaction();

        //Update hak akses.
        $applicationRole = ApplicationRole::findOrFail($id);

        // validasi kode role tidak boleh sama.
        Validator::make($data, [
            'role_code' => [
                Rule::unique('application_roles')
                    ->where('application_id', $applicationRole->application_id)
                    ->where('deleted_at', null)
                    ->ignore($id, 'id')
            ]
        ], [
            'role_code.unique' => 'Kode role sudah terdaftar'
        ])->validate();

        $applicationRole->update($data);

        DB::commit();
        return $applicationRole;
    }

    /**
     * Hapus role aplikasi.
     * 
     * @param int $id
     * @return void
     */
    public static function deleteApplicationRole(int $id): void
    {
        $applicationRole = ApplicationRole::findOrFail($id);

        // Cek apakah role aplikasi punya relasi dengan navigasi.
        if ($applicationRole->applicationRolesNavigations()->count() > 0) {
            throw new \Exception('Role tidak bisa dihapus karena sudah menjadi referensi navigasi.');
        }

        $applicationRole->delete();
    }
}
