<?php

namespace App\Services;

use App\Helpers\CMS;
use App\Models\Application;
use App\Models\ApplicationClient;
use App\Models\ApplicationUser;
use App\Models\ApplicationUsersRole;
use App\Models\ClientModuleRatingSetting;
use Illuminate\Support\Facades\DB;

class ApplicationClientManagementService extends Service
{
    public function __construct()
    {
    }

    /**
     * Ambil data klien aplikasi.
     * 
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getApplicationClients(int $applicationId, int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $applicationClient = ApplicationClient::filterPage($filter)
            ->where('application_id', $applicationId)
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $applicationClient->paginate($limit, ['*'], 'page', $page);
        }

        return $applicationClient->get();
    }

    /**
     * Ambil data klien aplikasi berdasarkan id.
     * 
     * @param int $id
     */
    public static function getApplicationClientById(int $id): ApplicationClient
    {
        return ApplicationClient::findOrFail($id);
    }

    /**
     * Ambil total pengguna yang telah memiliki step navigasi.
     * 
     * @param int $clientId
     * @param int $applicationId
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @param array $sort
     * @param bool $withNavigationDone
     * 
     * @return mixed
     */
    public static function getClientUsers(
        int $clientId,
        int $applicationId,
        int|null $page = null,
        int|null $limit = null,
        array $filter = [],
        array $sort = [],
        bool $withNavigationDone = false
    ): mixed {
        $applicationUser = ApplicationUser::where('client_id', $clientId)
            ->where('application_id', $applicationId)
            ->whereHas('userRoles.stepProgresses', function ($query) {
                $query->whereNotNull('id');
            })
            ->when($withNavigationDone, function ($query) {
                $query->selectRaw(
                    'application_users.*, aur.role_code, aur.id as role_id, SUM(CASE WHEN nv.is_done = true THEN 1 ELSE 0 END) as navigation_done_total'
                )
                    ->join('application_users_roles as aur', 'aur.application_user_id', '=', 'application_users.id')
                    ->leftJoin(
                        DB::raw(
                            '(
                            SELECT n.*, nsp.user_role_id, nsp.is_done FROM navigations n
                            LEFT JOIN (SELECT ns.navigation_id, SUM(CASE WHEN sp.is_done = true THEN 1 ELSE 0 END) = COUNT(ns.id) as is_done,
                            sp.application_users_role_id as user_role_id
                            FROM navigation_steps ns JOIN step_progress sp ON sp.navigation_step_id = ns.id
                            GROUP BY ns.navigation_id, sp.application_users_role_id) nsp ON nsp.navigation_id = n.id
                        ) nv'
                        ),
                        'nv.user_role_id',
                        'aur.id'
                    )
                    ->groupBy('application_users.id', 'aur.id');
            })
            ->filterPage($filter)
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $applicationUser->paginate($limit, ['*'], 'page', $page);
        }

        return $applicationUser->get();
    }

    /**
     * Ambil total navigasi terselesaikan berdasarkan pengguna
     * 
     * @param int $id
     * @param int $idUserRole 
     * @param int $applicationId
     */
    public static function getUserNavigationDoneTotalById(int $id, int $idUserRole, int $applicationId)
    {
        $modules = Application::find($applicationId)->modules;

        // Ambil semua navigasi dari modul, setelah itu di flatting menjadi satu collection.
        $navigations = $modules->map(function ($module) {
            return $module->navigations()->with('navigationSteps')->where('is_published', true)->get();
        })->flatten();
        $total = $navigations
            ->where('is_published', true)->map(function ($navigation) use ($id, $idUserRole) {
                $usersRole = ApplicationUsersRole::whereHas('applicationUser', function ($query) use ($id) {
                    $query->where('id', $id);
                })
                    ->where('id', $idUserRole)->has('stepProgresses');

                $totalStep = $navigation->navigationSteps->count();
                $totalUserProgressDone = $navigation->navigationSteps;

                $totalUserProgressDone = $usersRole->whereHas('stepProgresses', function ($query) use ($totalStep, $navigation) {
                    $query->where('is_done', true)
                        ->whereHas('navigationStep', function ($query) use ($navigation) {
                            $query->where('navigation_id', $navigation->id);
                        })
                        ->select('application_users_role_id')
                        ->groupBy('application_users_role_id')
                        ->havingRaw('COUNT(*) = ' . $totalStep);
                })->count();

                return $totalUserProgressDone;
            })->sum();

        return $total;
    }

    /**
     * Ambil total persentase semua pengguna yang meneyelesaikan semua navigasi dalam 1 klien
     * 
     * @param int $clientId
     */
    public static function getUserProgressDonePercentage(int $clientId, int $applicationId): int
    {
        $modules = Application::find($applicationId)->modules;

        // Ambil semua navigasi dari modul, setelah itu di flatting menjadi satu collection.
        $navigations = $modules->map(function ($module) {
            return $module->navigations()->with('navigationSteps')->where('is_published', true)->get();
        })->flatten();

        // Akumulasikan semua persentase pengguna yang telah menyelesaikan step di suatu navigasi.
        $total = $navigations
            ->where('is_published', true)->map(function ($navigation) use ($clientId) {
                $usersRole = ApplicationUsersRole::whereHas('applicationUser', function ($query) use ($clientId) {
                    $query->where('client_id', $clientId);
                })->has('stepProgresses');
                $totalUserRole = $usersRole->count();
                $totalStep = $navigation->navigationSteps->count();
                $totalUserProgressDone = $navigation->navigationSteps;
                // Ambil semua user yang telah menyelesaikan semua step di suatu navigasi. hitungannya adalah misalkan di navigasi ada 5 
                // step yang selesai maka dia dihitung 1, jika step yang selesai kurang dari 5 maka tidak dihitung 0.
                // Kalau misalkan 1 pengguna memiliki 5 record step navigasi dengan role yang berbeda maka perhitungannya akan digrouping
                // berdasarkan role dan dihitung berapa banyak role yang telah menyelesaikan semua step di suatu navigasi.
                $totalUserProgressDone = $usersRole->whereHas('stepProgresses', function ($query) use ($totalStep, $navigation) {
                    $query->where('is_done', true)
                        ->whereHas('navigationStep', function ($query) use ($navigation) {
                            $query->where('navigation_id', $navigation->id);
                        })
                        ->select('application_users_role_id')
                        ->groupBy('application_users_role_id')
                        ->havingRaw('COUNT(*) = ' . $totalStep);
                })->count();

                $totalUserRole = $totalUserRole == 0 ? 1 : $totalUserRole;

                $percentage = $totalUserProgressDone / $totalUserRole * 100;
                return $percentage;
            })->sum();

        $navigationTotal = $navigations->count() === 0 ? 1 : $navigations->count();

        return $total / $navigationTotal;
    }

    /**
     * Sinkronisasi data klien dari CMS.
     * 
     * @param string $service
     */
    public static function sync(string $service): void
    {
        // Ambil data klien dari CMS.
        $getCMS = CMS::clients($service);
        $clients = $getCMS['data'];
        $fields = $getCMS['fields'];

        // masukkan id aplikasi ke dalam data klien.
        $clients = array_values(array_map(function ($item) use ($fields, $service) {
            $mapping = [
                'code' => $item[$fields[0]],
                'name' => $item[$fields[1]],
                'sync_from' => $service,
            ];
            $mapping['application_id'] = session()->get('active-application')->id;
            if (isset($fields[2])) {
                $mapping['url'] = $item[$fields[2]];
            };

            if (isset($fields[3])) {
                $mapping['pic_of_cs'] = $item[$fields[3]];
            };
            return $mapping;
        }, $clients));

        foreach ($clients as $client) {
            $client = ApplicationClient::updateOrCreate(
                ['code' => $client['code'], 'application_id' => $client['application_id']],
                $client
            );
        }
    }

    /**
     * Set klien aktif. Jika klien aktif maka navigasi akan ditampilkan.
     */
    public static function setActiveNavigation(int|string $id): void
    {
        ApplicationClient::find($id)->update([
            'is_active' => true
        ]);
    }

    /**
     * Set klien tidak aktif. Jika klien tidak aktif maka navigasi tidak akan ditampilkan.
     */
    public static function setInactiveNavigation(int|string $id): void
    {
        ApplicationClient::find($id)->update([
            'is_active' => false
        ]);
    }

    /**
     * Ambil semua module rating settings untuk client tertentu
     */
    public static function getModuleRatingSettings(int $clientId): array
    {
        $settings = ClientModuleRatingSetting::where('client_id', $clientId)
            ->get()
            ->keyBy('module_code')
            ->toArray();

        return $settings;
    }

    /**
     * Ambil setting rating untuk client dan module tertentu
     * Return default false jika belum ada setting (tidak aktif)
     */
    public static function getModuleRatingSetting(int $clientId, string $moduleCode): bool
    {
        $setting = ClientModuleRatingSetting::where('client_id', $clientId)
            ->where('module_code', $moduleCode)
            ->first();

        // Default disabled jika belum ada setting
        return $setting ? $setting->is_rating_enabled : false;
    }

    /**
     * Set rating enabled untuk client dan module tertentu
     */
    public static function setModuleRatingEnabled(int $clientId, string $moduleCode, bool $enabled): void
    {
        ClientModuleRatingSetting::updateOrCreate(
            [
                'client_id' => $clientId,
                'module_code' => $moduleCode,
            ],
            [
                'is_rating_enabled' => $enabled,
            ]
        );
    }

    /**
     * Set rating disabled untuk client dan module tertentu
     */
    public static function setModuleRatingDisabled(int $clientId, string $moduleCode): void
    {
        self::setModuleRatingEnabled($clientId, $moduleCode, false);
    }
}
