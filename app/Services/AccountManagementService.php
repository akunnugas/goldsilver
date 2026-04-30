<?php

namespace App\Services;

use App\Models\ApplicationPermission;
use App\Models\External\UserSSO;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class AccountManagementService extends Service
{
    /**
     * Ambil data akun.
     * 
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getAccounts(int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $users = User::filterPage($filter)
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $users->paginate($limit, ['*'], 'page', $page);
        }

        return $users->get();
    }

    /**
     * Ambil data akun berdasarkan id.
     * 
     * @param int $id
     * @return User
     */
    public static function getAccountById(int $id): User
    {
        return User::findOrFail($id);
    }

    /**
     * Buat akun baru.
     * 
     * @param array $data
     * @return User
     */
    public static function createAccount($data): User
    {
        DB::beginTransaction();

        // Cari user sso berdasarkan email.
        $findSSO = UserSSO::findUserByEmail($data['email']);

        // user sso belum terdaftar. maka buat undangan sso baru.
        if (empty($findSSO['data'])) {
            static::inviteUser(name: $data['name'], email: $data['email'], phone: $data['phone']);
        }

        if (isset($data['profile'])) {
            $folderName = 'public/users';
            // Rubah nama file logo.
            $originalExt = $data['profile']->getClientOriginalExtension();
            $hashedName = preg_replace('/\s+/', '', strtolower($data['name']))
                . '-' . Carbon::now()->format('YmdHms') . Str::random(7)
                . '.' . $originalExt;

            // Simpan profile.
            Storage::putFileAs($folderName, $data['profile'], $hashedName);
            unset($data['profile']);
            if (Storage::getDefaultDriver() == 's3') {
                $data['profile_url'] = Storage::url($folderName . '/' . $hashedName);
                Storage::setVisibility($folderName . '/' . $hashedName, 'public');
            } else {
                $data['profile_url'] = URL::asset('storage/users/' . $hashedName);
            }
        }

        $user = User::create($data);

        DB::commit();

        return $user;
    }


    /**
     * Update akun.
     * 
     * @param int $id
     * @param array $data
     * @return User
     */
    public static function updateAccount(int $id, array $data = []): User
    {
        DB::beginTransaction();

        $user = User::findOrFail($id);

        if (isset($data['profile'])) {
            $folderName = 'public/users';
            // Rubah nama file logo.
            $originalExt = $data['profile']->getClientOriginalExtension();
            $hashedName = preg_replace('/\s+/', '', strtolower($data['name']))
                . '-' . Carbon::now()->format('YmdHms') . Str::random(7)
                . '.' . $originalExt;

            // Hapus profile user yang lama
            $oldFilePath = $folderName . '/' . basename($user->profile_url);
            if (Storage::exists($oldFilePath)) {
                Storage::delete($oldFilePath);
            }
            // Simpan profile.
            Storage::putFileAs($folderName, $data['profile'], $hashedName);
            unset($data['profile']);
            if (Storage::getDefaultDriver() == 's3') {
                $data['profile_url'] = Storage::url($folderName . '/' . $hashedName);
                Storage::setVisibility($folderName . '/' . $hashedName, 'public');
            } else {
                $data['profile_url'] = URL::asset('storage/users/' . $hashedName);
            }
        }

        $data['updated_by'] = auth()->user()->id;
        $data['updated_at'] = Carbon::now();

        $user->update($data);

        DB::commit();

        return $user;
    }

    /**
     * Delete akun.
     * 
     * @param int $id
     * @return void
     */
    public static function deleteAccount(int $id): void
    {
        DB::beginTransaction();

        $user = User::findOrFail($id);

        // Hapus profile user yang lama
        $oldFilePath = 'public/users/' . basename($user->profile_url);
        if (Storage::exists($oldFilePath)) {
            Storage::delete($oldFilePath);
        }

        $user->delete();

        DB::commit();
    }

    /**
     * Set permission.
     * 
     * @param int|null $id
     * @param array $data
     * @return User
     */
    public static function setApplicationPermission(int|null $id = null, array $data = []): User
    {
        DB::beginTransaction();

        $user = User::findOrFail($id);

        // Jika role super admin, maka tidak boleh mengubah permission.
        if ($user->role == User::ROLE_SUPERADMIN) {
            throw new Exception('Tidak boleh mengubah permission super admin.');
        }

        $data = collect($data)->map(function ($item) use ($id) {
            return [
                'user_id' => $id,
                'application_id' => $item,
            ];
        });

        $storedIds = $data->pluck('application_id');

        // Unset permission yang tidak ada di data.
        $user->applicationPermissions()
            ->withTrashed()
            ->whereNotIn('application_id', $storedIds)
            ->delete();

        // Restore permission yang ada di data.
        $user->applicationPermissions()
            ->withTrashed()
            ->whereIn('application_id', $storedIds)
            ->restore();

        // Buat permission baru. Jika permission sudah ada, maka tidak akan dibuat.
        foreach ($data->toArray() as $item) {
            ApplicationPermission::withTrashed()->firstOrCreate($item);
        }

        DB::commit();

        return $user;
    }

    public static function inviteUser(string $name, string $email, int|null $phone = null)
    {
        $dataUser = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
        ];

        // check jika sudah di invite di sso
        $findInvitation = UserSSO::findInvitationByEmail($email);
        if (empty($findInvitation['data'])) {
            $user = UserSSO::inviteEmailUser($dataUser);
        } else {
            $user = UserSSO::reInviteEmailUser(
                id: $findInvitation['data'][0]['id'],
                data: $dataUser
            );
        };

        return $user;
    }
}
