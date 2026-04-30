<?php

namespace App\Services\Api;

use App\Models\Module;
use App\Models\StepProgress;
use App\Models\ApplicationUsersRole;
use App\Models\Navigation;
use App\Services\Service;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class NavigationManagementService extends Service
{
    /**
     * Mendapatkan navigasi.
     * 
     * @param string $moduleCode
     * @param int|null $applicationId
     * @param int|null $page
     * @param int|null $limit
     * 
     * @return mixed
     */
    public function getNavigations(string $moduleCode, int|null $applicationId, int|null $page, int|null $limit)
    {
        $module = Module::with('navigations')->where('application_id', $applicationId)
            ->where('module_code', $moduleCode)->first();

        $navigations = $module?->navigations()
            // Jika pagination tidak kosong maka, lakukan pagination.
            ->when(isset($page) && isset($limit), function ($query) use ($page, $limit) {
                $query->paginate($limit, ['*'], 'page', $page);
            })
            // Menambahkan count progress masing masing step
            ->with('navigationSteps');

        return $navigations;
    }

    /**
     * Mendapatkan navigasi dengan progress user.
     * 
     * @param string $moduleCode
     * @param int|null $page
     * @param int|null $limit
     * 
     * @return mixed
     */
    public function getNavigationWithUserProgress(string $moduleCode, int|null $page, int|null $limit): mixed
    {
        // Jika client tidak aktif maka return array kosong
        if(!$this->auth['user']?->client->is_active) {
            return [];
        };

        $navigations = Navigation::when(
            isset($this->auth),
            // Jika session tidak kosong maka, Ambil role user berdasarkan session user.
            function ($query) {
                // Mengambil semua keyword dari navigasi yang diakses user. di modul terkait.
                $allKeywords = array_map(function ($item) {
                    if (isset($item)) {
                        return json_decode($item, true);
                    }
                    return [];
                }, $query->pluck('role_keyword')->toArray());
                $allKeywords = array_merge(...$allKeywords);
                $allKeywords = array_unique($allKeywords);
                // role utama user.
                $baseUserRole = $this->auth['user']->role->baseRole($this->auth['application']->id);
                // Ambil nama role user dari payload user yang diambil dari middleware.
                $userRoleName = strtolower($this->auth['user']->role->role_name);
                // Filter keyword berdasarkan nama role user.
                $keywords = array_filter($allKeywords, function ($value) use ($userRoleName) {
                    return strpos(strtolower($userRoleName), strtolower($value)) !== false;
                });
                foreach ($keywords as $i => $keyword) {
                    if ($i === 0) {
                        $query->whereJsonContains('role_keyword', $keyword);
                    } else {
                        $query->orWhereJsonContains('role_keyword', $keyword);
                    }
                }
                $query->orWhereHas('applicationRolesNavigations', function ($query) use ($baseUserRole) {
                    $query->where('application_role_id', $baseUserRole?->id);
                });
            }
        );

        if (isset($page) && isset($limit)) {
            $navigations = $navigations->paginate($limit, ['*'], 'page', $page)
                ->load('module');
        } else {
            $navigations = $navigations->get()
                ->load('module');
        }

        // filter dengan module code dan application id
        $navigations = $navigations->where('module.application_id', $this->auth['application']->id)
            ->where('module.module_code', $moduleCode)
            ->where('is_published', true);

        // Mapping data navigasi dengan progress user
        $data = $navigations?->map(function ($item) {
            // jika kosong maka, ambil role dari payload user yang diambil dari middleware.
            $userRole = $this->auth['user']->role;
            // Ambil Progress user
            $stepProgress = StepProgress::whereHas('navigationStep', function ($query) use ($item) {
                $query->where('navigation_id', $item->id);
            })
                ->where('application_users_role_id', $userRole->id);
            $countProgressDone = $stepProgress->where('is_done', true)->count();
            if ($item->navigationSteps->count() > 0) {
                $progressPercentage = ($countProgressDone / $item->navigationSteps->count()) * 100;
            } else {
                $progressPercentage = 0;
            }
            // Mengembalikan progress
            $item['progress'] = [
                'percentage' => (int) $progressPercentage,
                'done' => $countProgressDone,
                'total' => $item->navigationSteps->count()
            ];

            $item['base_path'] = $item->module->base_path;
            $item['module_code'] = $item->module->module_code;
            return $item;
        })?->toArray();

        $data = array_map(function ($item) {
            return Arr::except(
                $item,
                [
                    'navigation_steps', 'created_by', 'updated_by', 'deleted_by',
                    'created_at', 'updated_at', 'deleted_at', 'module'
                ]
            );
        }, $data);
        return array_values($data);
    }

    /**
     * Generate navigasi user berdasarkan navigasi yang dipilih.
     * 
     * @param int $id
     * @return mixed
     */
    public function findOrGenerateNavigation($id): mixed
    {
        $user = $this->auth['user'];
        // Jika client tidak aktif maka throw exception
        if(!$user?->client->is_active) {
            $this->exceptNotFound();
        };
        $application = $this->auth['application'];
        $userRole = $user->role;
        // Jika kosong maka, ambil role dari payload user yang diambil dari middleware.
        $baseRole = $userRole->baseRole($application->id) ?? $userRole;
        // Ambil nama role user dari payload user yang diambil dari middleware.
        $userRoleName = strtolower($this->auth['user']->role->role_name);

        DB::beginTransaction();

        $navigation = Navigation::with('navigationSteps')
            ->find($id);

        // cek apakah role user masuk ke dalam keyword navigasi
        $isKeywordMatch = false;
        $keywords = isset($navigation->role_keyword) ? json_decode($navigation->role_keyword, true) : [];
        foreach ($keywords as $keyword) {
            if (strpos(strtolower($userRoleName), strtolower($keyword)) !== false) {
                $isKeywordMatch = true;
                break;
            }
        }

        $isUserRoleMatch = $navigation?->applicationRolesNavigations()->where('application_role_id', $baseRole?->id)->exists();

        // cek apakah role terdaftar di navigasi atau role user masuk ke dalam keyword navigasi
        if (!$isUserRoleMatch && !$isKeywordMatch) {
            $this->exceptNotFound();
        }

        // cek apakah navigasi sudah dipublish atau belum
        if (!$navigation->is_published) {
            $this->exceptNotFound();
        }

        // ambil step progress berdasarkan navigasi yang dipilih.
        $stepProgress = StepProgress::where('application_users_role_id', $userRole->id)->whereHas('navigationStep', function ($query) use ($id) {
            $query->where('navigation_id', $id);
        })->get();

        // Compare step progress dengan step navigasi. Jika tidak sama maka akan digenerate ulang yang belum ada.
        $stepProgress = $navigation->navigationSteps->whereNotIn('id', $stepProgress->pluck('navigation_step_id'));

        $data = [];

        // Pengecekan jika user belum generate navigasi. Maaka akan digenerate navigation step.
        if ($stepProgress->isNotEmpty()) {
            // Menggenerate step navigasi user.
            foreach ($stepProgress as $step) {
                StepProgress::create([
                    'application_users_role_id' => $userRole->id,
                    'navigation_step_id' => $step->id,
                    'is_done' => false,
                ]);
            }
        }

        // Commit data.
        DB::commit();

        // Ambil data detail dan step navigasi.
        $stepProgress = StepProgress::where('application_users_role_id', $userRole->id)->whereHas('navigationStep', function ($query) use ($id) {
            $query->where('navigation_id', $id);
        })->get();

        $data = [
            ...Arr::except(
                $navigation->toArray(),
                ['created_by', 'updated_by', 'deleted_by', 'created_at', 'updated_at', 'deleted_at', 'navigation_steps']
            ),
        ];

        // Mapping data step navigasi.
        $data['steps'] = $stepProgress->map(function ($item) use ($user) {
            return [
                'id' => $item->id,
                ...Arr::except(
                    $item->navigationStep->toArray(),
                    ['created_by', 'updated_by', 'deleted_by', 'created_at', 'updated_at', 'deleted_at', 'id']
                ),
                'updated_at' => $item->updated_at->setTimezone($user->timezone)->translatedFormat('d F Y, H:i'),
                'is_done' => $item->is_done,
            ];
        });

        // Mengembalikan data step navigasi.
        return $data;
    }

    /**
     * Reset navigasi user berdasarkan navigasi yang dipilih.
     * 
     * @param int $id
     * @return mixed
     */
    public function resetNavigation($id): mixed
    {
        $user = $this->auth['user'];
        // Jika client tidak aktif maka throw exception
        if(!$user?->client->is_active) {
            $this->exceptNotFound();
        };
        $userRole = $user->role;

        DB::beginTransaction();

        // Ambil role user berdasarkan session user.
        $userRole = ApplicationUsersRole::with('stepProgresses')->where('id', $userRole->id)->first();
        $steps = $userRole->stepProgresses->load('navigationStep')->where('navigationStep.navigation_id', $id)->pluck('id');
        $steps = StepProgress::whereIn('id', $steps);
        if ($steps->count() == 0) {
            throw new \Exception('Navigation not found!', 404);
        }
        $steps->update(
            [
                'is_done' => false,
            ]
        );

        DB::commit();

        $steps = $steps->get(['id', 'is_done', 'updated_at'])
            ->map(function ($item) use ($user) {
                $parsedTime = Carbon::parse($item['updated_at'])
                    ->setTimezone($user->timezone)->translatedFormat('d F Y, H:i');
                return [
                    'id' => $item['id'],
                    'is_done' => $item['is_done'],
                    'updated_at' => $parsedTime
                ];
            });

        return $steps;
    }

    /**
     * Except not found.
     * 
     * @throws Exception
     */
    private function exceptNotFound(): Exception
    {
        throw new \Exception('Role or Navigation not found!', 404);
    }
}
