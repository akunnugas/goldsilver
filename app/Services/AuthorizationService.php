<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationClient;
use App\Models\ApplicationRole;
use App\Models\ApplicationUser;
use App\Models\ApplicationUsersRole;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorizationService
{
    /**
     * Set middleware auth
     * 
     * @param Request $request
     * @return mixed
     */
    public static function authenticateRequest(Request $request): mixed
    {
        // Mengecek apakah header Application-Id ada
        $applicationId = $request->header('X-Application-Id');
        $application = Application::where('application_id', (string) $applicationId)->first();
        $unauthorizedResponse = static::setResponse(Response::HTTP_UNAUTHORIZED);

        if (!$application) {
            return $unauthorizedResponse;
        }

        // Ambil bearer token
        $bearerToken = $request->bearerToken();
        try {
            $requiredUserPayload = ['reference_code', 'name', 'email', 'role', 'role_name'];
            $jwtPayload = JWT::decode($bearerToken, new Key($application->application_secret, 'HS256'));
            $applicationUser = (array) $jwtPayload->user;
            $applicationClient = (array) $jwtPayload->client;
            $requiredClientPayload = ['code', 'name'];

            if (
                $jwtPayload->host != preg_replace('~^((?:https?://)?[^/]+).*~', '$1', $request->header('referer'))
            ) {
                return static::setResponse(Response::HTTP_UNAUTHORIZED, 'Request origin is not allowed.');
            }

            // Jika payload user jwt tidak lengkap, maka respon autorisasi tidak valid
            foreach ($requiredUserPayload as $payload) {
                if (!isset($applicationUser[$payload])) {
                    return $unauthorizedResponse;
                }
            }

            // Jika payload client jwt tidak lengkap, maka respon autorisasi tidak valid
            foreach ($requiredClientPayload as $payload) {
                if (!isset($applicationClient[$payload])) {
                    return $unauthorizedResponse;
                }
            }

            $userRole = $applicationUser['role'];
            $userRoleName = $applicationUser['role_name'];
            unset($applicationUser['role']);

            // Membuat atau mengambil client
            $client = ApplicationClient::firstOrCreate(
                [
                    'application_id' => $application->id,
                    'code' => $applicationClient['code'],
                ],
                [
                    'application_id' => $application->id,
                    ...$applicationClient
                ]
            );

            // Membuat atau mengambil user
            $user = ApplicationUser::firstOrCreate(
                [
                    'reference_code' => $applicationUser['reference_code'],
                    'client_id' => $client->id,
                ],
                [
                    'application_id' => $application->id,
                    'client_id' => $client->id,
                    ...$applicationUser
                ]
            );

            // Update user jika ada perubahan
            ApplicationUser::find($user->id)->update([
                ...$applicationUser
            ]);

            // Membuat atau mengambil user role
            $role = ApplicationUsersRole::firstOrCreate(
                [
                    'application_user_id' => $user->id,
                    'role_code' => $userRole
                ],
                [
                    'application_user_id' => $user->id,
                    'role_code' => $userRole
                ]
            );

            $user = ApplicationUser::find($user->id);
            $roleId = ApplicationRole::where('application_id', $application->id)
                ->where('role_code', $userRole)->value('id');

            // Menambahkan user role ke dalam objek user sesuai parameter yang dikirim
            $user->role = $role;
            $user->role->role_name = $userRoleName;
            $user->role->role_id = $roleId;
            $user->timezone = $applicationUser['timezone'] ?? 'Asia/Jakarta';
        } catch (\Exception $e) {
            // Jika ada error, maka respon autorisasi tidak valid
            return $unauthorizedResponse;
        }

        // Menambahkan payload ke request
        $request->merge([
            'auth' => [
                'application' => $application,
                'user' => $user
            ],
        ]);

        return static::setResponse(Response::HTTP_OK, 'Success');
    }

    /**
     * Set middleware auth for admin
     * 
     * @param Request $request
     * @return mixed
     */
    public static function authenticateAdmin(Request $request): mixed
    {
        $unauthorizedResponse = static::setResponse(Response::HTTP_UNAUTHORIZED);

        // Ambil bearer token
        $bearerToken = $request->bearerToken();
        if (!$bearerToken) {
            return $unauthorizedResponse;
        }

        [, $jwtPayload] = explode('.', $bearerToken);
        $jwtPayload = JWT::jsonDecode(JWT::urlsafeB64Decode($jwtPayload));

        $userId = $jwtPayload?->user?->id;
        if (!$userId) {
            return $unauthorizedResponse;
        }

        $user = User::select(['id', 'role', 'user_secret'])->find($userId);
        if (empty($user) || empty($user->user_secret) || !in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SUPERADMIN])) {
            return $unauthorizedResponse;
        }

        // Validasi token, payload sudah didapatkan sebelumnya
        try {
            JWT::decode($bearerToken, new Key($user->user_secret, 'HS256'));
        } catch (\Exception $e) {
            // Jika ada error, maka respon autorisasi tidak valid
            return $unauthorizedResponse;
        }

        // Menambahkan payload ke request
        $request->merge([
            'auth' => [
                'user' => $user
            ],
        ]);

        return static::setResponse(Response::HTTP_OK, 'Success');
    }

    /**
     * Set response
     * 
     * @param int|null $code
     * @param string|null $status
     * 
     * @return array
     */
    private static function setResponse(int|null $code = null, string|null $message = null): array
    {
        $response = [
            'status' => $code ?? Response::HTTP_UNAUTHORIZED,
            'message' => $message ?? 'API request are not allowed.',
        ];

        return $response;
    }
}
