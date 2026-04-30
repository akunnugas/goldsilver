<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;

class SessionManagementService extends Service
{
    /**
     * Set session aplikasi
     * 
     * @param int $id
     * @param int|null $navAppId
     * @return void
     */
    public static function setApplicationSession(int $id, int|null $navAppId = null): void
    {
        $application = ApplicationManagementService::getApplicationById($id);
        session()->put('active-application', $application);

        // Ambil aplikasi navigasi ID 1
        $navigationApp = ApplicationManagementService::getApplicationById($navAppId ?? 1);

        // Cek token navigasi apakah ada atau belum
        $token = session()->get('navigation-guide');
        if (!isset($token)) {
            $data = [];
            // get origin
            $data['host'] = request()->getSchemeAndHttpHost();
            $data['user'] = collect(auth()->user())->only(['name', 'email', 'role'])->toArray();
            $data['user']['role_name'] = User::getValidRoleName(auth()->user()->role);
            $data['user']['reference_code'] = auth()->user()->id;
            $data['user']['timezone'] = 'Asia/Jakarta';

            // client
            $data['client'] = [
                'code' => 'navigation',
                'name' => 'Navigation'
            ];

            $token = JWT::encode($data, $navigationApp->application_secret, 'HS256');
            session()->put('navigation-guide', [
                '_token' => $token,
                '_application' => $navigationApp
            ]);
        }
    }

    /**
     * Unset session aplikasi
     * 
     * @return void
     */
    public static function unsetApplicationSession(): void
    {
        session()->forget('active-application');
        session()->forget('navigation-guide');
    }
}
