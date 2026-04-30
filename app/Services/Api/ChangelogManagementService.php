<?php

namespace App\Services\Api;

use App\Enums\ChangelogType;
use App\Models\ApplicationRole;
use App\Models\Changelog;
use App\Models\ChangelogDetail;
use App\Models\ChangelogRead;
use App\Models\Module;
use App\Services\Service;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use stdClass;

class ChangelogManagementService extends Service
{
    /**
     * Dapatkan daftar changelog.
     * Dari file list.json + slug.json. Jika file belum ada, generate dulu dari DB lalu layani dari file.
     *
     * @param string $moduleCode
     * @param int $page
     * @param int $limit
     * @return mixed
     */
    public function getChangelogs(string $moduleCode, int $page, int $limit): mixed
    {
        [$user, $module] = $this->getUserAndModule($moduleCode);

        $applicationId = $this->auth['application']->id;
        $roleCode = $user->role->role_code;
        $listPath = self::getListJsonPath($applicationId, $module, $roleCode);

        if (Storage::disk('public')->exists($listPath)) {
            return $this->getChangelogsFromJson($applicationId, $module, $roleCode, $listPath, $page, $limit);
        }

        // Fallback: generate file JSON untuk (app, module, role) lalu baca dari file
        self::generateChangelogJsonForModuleRole($applicationId, $module, $user->role->role_id);
        if (Storage::disk('public')->exists($listPath)) {
            return $this->getChangelogsFromJson($applicationId, $module, $roleCode, $listPath, $page, $limit);
        }

        return [
            'per_page' => $limit,
            'current_page' => $page,
            'has_more_pages' => false,
            'data' => [],
        ];
    }

    /**
     * Daftar changelog dari file list.json + file slug.json.
     */
    private function getChangelogsFromJson(int $applicationId, Module $module, string $roleCode, string $listPath, int $page, int $limit): array
    {
        $listContent = Storage::disk('public')->get($listPath);
        $list = json_decode($listContent, true);
        if (!is_array($list)) {
            return [
                'per_page' => $limit,
                'current_page' => $page,
                'has_more_pages' => false,
                'data' => [],
            ];
        }

        $offset = ($page - 1) * $limit;
        $slice = array_slice($list, $offset, $limit + 1);
        $hasPages = count($slice) > $limit;
        if ($hasPages) {
            array_pop($slice);
        }

        $data = [];
        foreach ($slice as $item) {
            $slugPath = self::findPage($applicationId, $module, $roleCode, $item['slug']);
            if (!Storage::disk('public')->exists($slugPath)) {
                $item['types'] = [];
                $data[] = $item;
                continue;
            }
            $detailContent = Storage::disk('public')->get($slugPath);
            $detail = json_decode($detailContent, true);
            $types = $detail['types'] ?? [];
            foreach ($types as $typeIndex => $type) {
                if (!isset($type['details']) || !is_array($type['details'])) {
                    continue;
                }
                foreach ($type['details'] as $j => $detailItem) {
                    $types[$typeIndex]['details'][$j] = is_array($detailItem) ? ($detailItem['title'] ?? $detailItem) : $detailItem;
                }
            }
            $item['types'] = $types;
            $data[] = $item;
        }

        return [
            'per_page' => $limit,
            'current_page' => $page,
            'has_more_pages' => $hasPages,
            'data' => $data,
        ];
    }

    /**
     * Daftar changelog dari database (fallback). Di-comment karena API hanya pakai JSON.
     */
    private function getChangelogsFromDb($user, Module $module, int $page, int $limit): array
    {
        // Fallback ke DB di-comment
        // [$sql, $param] = Changelog::queryByUser($module, $user);
        // $sql .= " limit ? offset ?";
        // $param[] = $limit + 1;
        // $param[] = ($page - 1) * $limit;
        // $data = DB::select($sql, $param);
        // if (count($data) > $limit) {
        //     $hasPages = true;
        //     unset($data[$limit]);
        // } else {
        //     $hasPages = false;
        // }
        // $ids = [];
        // foreach ($data as $changelog) {
        //     $ids[] = $changelog->id;
        // }
        // $details = ChangelogDetail::select(['changelog_id', 'type', 'title', 'module_id', 'role_ids'])
        //     ->whereIn('changelog_id', $ids)
        //     ->where('module_id', $module->id)
        //     ->whereRaw('? = any(role_ids)', [$user->role->role_id])
        //     ->orderBy('sort_order')
        //     ->get()
        //     ->groupBy('changelog_id');
        // foreach ($data as $changelogIndex => $changelog) {
        //     $changelog->release_date_format = Carbon::parse($changelog->release_date)->translatedFormat('j F Y');
        //     if (!isset($details[$changelog->id]) || $details[$changelog->id]->isEmpty()) {
        //         $changelog->types = [];
        //         $data[$changelogIndex] = $changelog;
        //         continue;
        //     }
        //     $detailsByType = $details[$changelog->id]->groupBy('type');
        //     $types = self::getPageData($detailsByType, $module->id, $user->role->role_id);
        //     foreach ($types as $typeIndex => $type) {
        //         foreach ($type['details'] as $j => $detail) {
        //             $types[$typeIndex]['details'][$j] = is_array($detail) ? ($detail['title'] ?? $detail) : $detail;
        //         }
        //     }
        //     $changelog->types = $types;
        //     $data[$changelogIndex] = $changelog;
        // }
        // return [
        //     'per_page' => $limit,
        //     'current_page' => $page,
        //     'has_more_pages' => $hasPages,
        //     'data' => $data,
        // ];

        return [
            'per_page' => $limit,
            'current_page' => $page,
            'has_more_pages' => false,
            'data' => [],
        ];
    }

    /**
     * Dapatkan changelog.
     * Dari file list.json + slug.json. Jika file belum ada, generate dulu dari DB lalu layani dari file.
     *
     * @param int $id
     * @param string $moduleCode
     * @return mixed
     */
    public function showChangelog(int $id, string $moduleCode): mixed
    {
        [$user, $module] = $this->getUserAndModule($moduleCode);

        $applicationId = $this->auth['application']->id;
        $roleCode = $user->role->role_code;
        $listPath = self::getListJsonPath($applicationId, $module, $roleCode);

        $data = null;
        if (Storage::disk('public')->exists($listPath)) {
            $data = $this->showChangelogFromJson($applicationId, $module, $roleCode, $listPath, $id);
        }

        // Fallback: generate file JSON untuk (app, module, role) lalu coba baca lagi
        if ($data === null) {
            self::generateChangelogJsonForModuleRole($applicationId, $module, $user->role->role_id);
            if (Storage::disk('public')->exists($listPath)) {
                $data = $this->showChangelogFromJson($applicationId, $module, $roleCode, $listPath, $id);
            }
        }

        if ($data !== null) {
            return $data;
        }

        $this->exceptNotFound();
    }

    /**
     * Detail changelog dari file list.json + slug.json. Return null jika tidak ditemukan.
     */
    private function showChangelogFromJson(int $applicationId, Module $module, string $roleCode, string $listPath, int $id): ?array
    {
        $listContent = Storage::disk('public')->get($listPath);
        $list = json_decode($listContent, true);
        if (!is_array($list)) {
            return null;
        }

        $slug = null;
        foreach ($list as $item) {
            if ((int) ($item['id'] ?? 0) === $id) {
                $slug = $item['slug'] ?? null;
                break;
            }
        }
        if ($slug === null) {
            return null;
        }

        $slugPath = self::findPage($applicationId, $module, $roleCode, $slug);
        if (!Storage::disk('public')->exists($slugPath)) {
            return null;
        }

        $detailContent = Storage::disk('public')->get($slugPath);
        $data = json_decode($detailContent, true);
        if (!is_array($data)) {
            return null;
        }

        $data['id'] = $id;
        $data['slug'] = $slug;

        return $data;
    }

    /**
     * Baca changelog.
     * 
     * @param int $id
     * @param string $moduleCode
     * @return mixed
     */
    public function readChangelog(int $id, string $moduleCode): mixed
    {
        [$user, $module] = $this->getUserAndModule($moduleCode);

        return ChangelogRead::firstOrCreate(
            [
                'changelog_id' => $id,
                'module_id' => $module->id,
                'user_id' => $user->id,
                'role_id' => $user->role->role_id,
            ],
            ['last_read_at' => now()]
        );
    }

    public function findLatestPage(string $moduleCode)
    {
        try {
            [$user, $module] = $this->getUserAndModule($moduleCode);
        } catch (Exception) {
            return null;
        }

        $data = Changelog::findLatestSlug($module, $user);
        if (empty($data)) {
            return null;
        }

        $page = self::findPage($this->auth['application']->id, $module, $user->role->role_code, $data['slug'], true);
        if (empty($page)) {
            return null;
        }

        return [
            'id' => $data['id'],
            'page' => $page,
            'read' => $data['read'],
        ];
    }

    // changelog dianggap yang paling terbaru
    public static function saveCache(int $changelogId)
    {
        $data = self::getPageDatas($changelogId);
        if (empty($data)) {
            return;
        }

        $changelogCache = new stdClass;
        $changelogCache->id = $changelogId;
        $changelogCache->slug = $data['slug'];

        $moduleIds = [];
        $roleIds = [];
        $moduleRoles = [];
        foreach ($data['types'] as $page) {
            $moduleIds[$page['module_id']] = true;
            $roleIds[$page['role_id']] = true;
            $moduleRoles[$page['module_id']][$page['role_id']] = true;
        }

        $pages = $data['types'];
        $applicationId = $data['application_id'];
        unset($data['types'], $data['application_id'], $data['slug']);

        // clear cache
        $dataCache = self::clearCache([$applicationId], array_keys($moduleIds), array_keys($roleIds));

        foreach ($moduleRoles as $moduleId => $roleIds) {
            foreach ($roleIds as $roleId => $true) {
                Changelog::saveCache($moduleId, $dataCache['roles'][$roleId], $changelogCache);
            }
        }

        // buat file static (satu file .json per kombinasi module + role)
        foreach ($pages as $page) {
            $module = $dataCache['modules'][$applicationId][$page['module_id']];
            $roleCode = $dataCache['roles'][$page['role_id']];
            $path = self::findPage($applicationId, $module, $roleCode, $changelogCache->slug);
            $pageContent = json_encode($data + ['types' => $page['data']], JSON_UNESCAPED_UNICODE);

            Storage::disk('public')->put($path, $pageContent);
        }

        // buat list.json per (app, module, role) agar GET /changelogs bisa baca dari file
        foreach ($moduleRoles as $moduleId => $roleIds) {
            foreach (array_keys($roleIds) as $roleId) {
                self::buildAndWriteListJson($applicationId, $moduleId, $roleId, $dataCache);
            }
        }

        // generate halaman statis public /changelog (full SSG)
        \App\Services\ChangelogManagementService::generatePublicChangelogPages($applicationId);
    }

    /**
     * Generate file JSON changelog untuk semua (app, module, role) seperti generate static HTML.
     * Menulis list.json + {slug}.json ke changelogs/{appId}/{moduleCode}/{roleCode}/.
     * Bisa dipanggil dengan applicationId (satu app) atau null (semua app yang punya changelog published).
     *
     * @param int|null $applicationId Jika null, generate untuk semua application yang punya changelog published.
     */
    public static function generateChangelogJsonFiles(?int $applicationId = null): void
    {
        if ($applicationId) {
            $app = \App\Models\Application::find($applicationId);
            if (! $app) {
                return;
            }
            $appIds = [$app->id];
        } else {
            $appIds = Changelog::where('is_published', true)->distinct()->pluck('application_id')->toArray();
        }

        foreach ($appIds as $appId) {
            self::generateChangelogJsonFilesForApp($appId);
        }
    }

    /**
     * Generate semua file JSON changelog untuk satu application.
     */
    private static function generateChangelogJsonFilesForApp(int $appId): void
    {
        $modules = Module::where('application_id', $appId)
            ->select(['id', 'application_id', 'module_code'])
            ->get()
            ->keyBy('id')
            ->groupBy('application_id', true);

        $roles = ApplicationRole::where('application_id', $appId)
            ->select(['id', 'application_id', 'role_code'])
            ->get();

        $roleCodes = [];
        foreach ($roles as $role) {
            $roleCodes[$role->id] = $role->role_code;
        }

        $dataCache = [
            'modules' => $modules,
            'roles' => $roleCodes,
        ];

        if (empty($modules[$appId]) || empty($roles)) {
            return;
        }

        foreach ($modules[$appId] as $module) {
            foreach ($roles as $role) {
                self::buildAndWriteListJson($appId, $module->id, $role->id, $dataCache);

                $changelogIds = ChangelogDetail::where('module_id', $module->id)
                    ->whereRaw('? = any(role_ids)', [$role->id])
                    ->pluck('changelog_id')
                    ->unique()
                    ->values()
                    ->all();

                $dirPath = self::findPage($appId, $module, $role->role_code);
                Storage::disk('public')->makeDirectory($dirPath);

                if (empty($changelogIds)) {
                    self::cleanupOrphanChangelogJsonFiles($dirPath, []);
                    continue;
                }

                $publishedSlugs = [];
                foreach ($changelogIds as $changelogId) {
                    $data = self::getPageDatas($changelogId, $appId, $module->id, $role->id);
                    if (empty($data)) {
                        continue;
                    }

                    $slug = $data['slug'];
                    $publishedSlugs[] = $slug;

                    foreach ($data['types'] as $page) {
                        if ((int) $page['module_id'] === (int) $module->id && (int) $page['role_id'] === (int) $role->id) {
                            $baseData = $data;
                            unset($baseData['types'], $baseData['application_id'], $baseData['slug']);
                            $pageContent = json_encode($baseData + ['types' => $page['data']], JSON_UNESCAPED_UNICODE);
                            $slugPath = self::findPage($appId, $module, $role->role_code, $slug);
                            Storage::disk('public')->put($slugPath, $pageContent);
                            break;
                        }
                    }
                }

                self::cleanupOrphanChangelogJsonFiles($dirPath, $publishedSlugs);
            }
        }
    }

    /**
     * Generate file JSON changelog untuk satu kombinasi (applicationId, module, role).
     * Dipanggil saat list.json atau slug.json tidak ditemukan agar request berikutnya dilayani dari file.
     *
     * @param int $applicationId
     * @param Module $module
     * @param int $roleId
     * @return void
     */
    public static function generateChangelogJsonForModuleRole(int $applicationId, Module $module, int $roleId): void
    {
        $role = ApplicationRole::where('application_id', $applicationId)->where('id', $roleId)->first();
        if (!$role) {
            return;
        }

        $modules = Module::where('application_id', $applicationId)
            ->select(['id', 'application_id', 'module_code'])
            ->get()
            ->keyBy('id')
            ->groupBy('application_id', true);

        $roles = ApplicationRole::where('application_id', $applicationId)
            ->select(['id', 'application_id', 'role_code'])
            ->get();

        $roleCodes = [];
        foreach ($roles as $r) {
            $roleCodes[$r->id] = $r->role_code;
        }

        $dataCache = [
            'modules' => $modules,
            'roles' => $roleCodes,
        ];

        if (empty($modules[$applicationId]) || !isset($roleCodes[$roleId])) {
            return;
        }

        self::buildAndWriteListJson($applicationId, $module->id, $roleId, $dataCache);

        $changelogIds = ChangelogDetail::where('module_id', $module->id)
            ->whereRaw('? = any(role_ids)', [$roleId])
            ->pluck('changelog_id')
            ->unique()
            ->values()
            ->all();

        $dirPath = self::findPage($applicationId, $module, $role->role_code);
        Storage::disk('public')->makeDirectory($dirPath);

        if (empty($changelogIds)) {
            self::cleanupOrphanChangelogJsonFiles($dirPath, []);
            return;
        }

        $publishedSlugs = [];
        foreach ($changelogIds as $changelogId) {
            $data = self::getPageDatas($changelogId, $applicationId, $module->id, $roleId);
            if (empty($data)) {
                continue;
            }

            $slug = $data['slug'];
            $publishedSlugs[] = $slug;

            foreach ($data['types'] as $page) {
                if ((int) $page['module_id'] === (int) $module->id && (int) $page['role_id'] === (int) $roleId) {
                    $baseData = $data;
                    unset($baseData['types'], $baseData['application_id'], $baseData['slug']);
                    $pageContent = json_encode($baseData + ['types' => $page['data']], JSON_UNESCAPED_UNICODE);
                    $slugPath = self::findPage($applicationId, $module, $role->role_code, $slug);
                    Storage::disk('public')->put($slugPath, $pageContent);
                    break;
                }
            }
        }

        self::cleanupOrphanChangelogJsonFiles($dirPath, $publishedSlugs);
    }

    /**
     * Hapus file {slug}.json yang slug-nya tidak ada di daftar published (unpublish/delete).
     * Jika $publishedSlugs kosong, hapus semua file .json di folder (termasuk list.json).
     */
    private static function cleanupOrphanChangelogJsonFiles(string $dirPath, array $publishedSlugs): void
    {
        if (! Storage::disk('public')->exists($dirPath)) {
            return;
        }

        $files = Storage::disk('public')->files($dirPath);

        if ($publishedSlugs === []) {
            foreach ($files as $file) {
                if (substr(basename($file), -5) === '.json') {
                    Storage::disk('public')->delete($file);
                }
            }
            return;
        }

        $publishedSet = array_flip($publishedSlugs);
        foreach ($files as $file) {
            $filename = basename($file);
            if ($filename === 'list.json') {
                continue;
            }
            if (substr($filename, -5) !== '.json') {
                continue;
            }
            $slug = substr($filename, 0, -5);
            if (! isset($publishedSet[$slug])) {
                Storage::disk('public')->delete($file);
            }
        }
    }

    public static function clearCache(array $applicationIds = [], array $moduleIds = [], array $roleIds = [])
    {
        // module prioritas pertama
        $query = Module::query();
        if (!empty($applicationIds)) {
            $query->whereIn('application_id', $applicationIds);
        }
        if (!empty($moduleIds)) {
            $query->whereIn('id', $moduleIds);
        }
        $modules = $query->select(['id', 'application_id', 'module_code'])->get()->keyBy('id')->groupBy('application_id', true);

        // baru role
        $query = ApplicationRole::query();
        if (!empty($applicationIds)) {
            $query->whereIn('application_id', $applicationIds);
        }
        if (!empty($roleIds)) {
            $query->whereIn('id', $roleIds);
        }
        $roles = $query->select(['id', 'application_id', 'role_code'])->get()->groupBy('application_id');

        // buat application id
        if (empty($applicationIds)) {
            $applicationIds = [];
            foreach ($modules->keys() as $applicationId) {
                $applicationIds[$applicationId] = $applicationId;
            }
            foreach ($roles->keys() as $applicationId) {
                $applicationIds[$applicationId] = $applicationId;
            }
        }

        // hapus cache dan static file
        $roleCodes = [];
        foreach ($applicationIds as $applicationId) {
            if (empty($roles[$applicationId])) {
                continue;
            }

            foreach ($roles[$applicationId] as $role) {
                $roleCodes[$role->id] = $role->role_code;

                if (empty($modules[$applicationId])) {
                    continue;
                }

                foreach ($modules[$applicationId] as $module) {
                    // hapus cache
                    Changelog::clearCache($module, $role);

                    // hapus static file
                    Storage::disk('public')->deleteDirectory(self::findPage($applicationId, $module, $role->role_code));
                }
            }
        }

        // return value untuk di-reuse, sangat spesifik :D
        return [
            'modules' => $modules,
            'roles' => $roleCodes,
        ];
    }

    private static function getPageDatas(int $changelogId, ?int $applicationId = null, ?int $moduleId = null, ?int $roleId = null)
    {
        // mengambil changelog
        $changelog = Changelog::where('is_published', true)->where('id', $changelogId)->first();
        if (empty($changelog)) {
            return null;
        }
        if (!empty($applicationId) && $changelog->application_id != $applicationId) {
            return null;
        }

        // mengambil detail
        $details = ChangelogDetail::where('changelog_id', $changelogId)->orderBy('sort_order')->get();
        if (empty($details)) {
            return null;
        }

        // mengambil data
        $moduleRoles = [];
        foreach ($details as $detail) {
            if (!empty($moduleId) && $moduleId != $detail->module_id) {
                continue;
            }

            foreach ($detail->role_ids as $detailRoleId) {
                if (!empty($roleId) && $roleId != $detailRoleId) {
                    continue;
                }

                $moduleRoles[$detail->module_id][$detailRoleId] = true;
            }
        }
        if (empty($moduleRoles)) {
            return null;
        }

        // mengambil data
        $details = $details->groupBy('type');

        $data = $changelog->only(['application_id', 'release_date', 'version', 'slug', 'description', 'image_overview', 'platform']);
        $data['release_date_format'] = Carbon::parse($data['release_date'])->translatedFormat('j F Y');
        $data['types'] = [];

        foreach ($moduleRoles as $dataModuleId => $dataRoleIds) {
            foreach ($dataRoleIds as $dataRoleId => $true) {
                $data['types'][] = [
                    'module_id' => $dataModuleId,
                    'role_id' => $dataRoleId,
                    'data' => self::getPageData($details, $dataModuleId, $dataRoleId),
                ];
            }
        }

        return $data;
    }

    private static function getPageData($detailsByType, $moduleId, $roleId)
    {
        $data = [];
        $typeLabels = ChangelogType::options();
        foreach ($typeLabels as $type => $label) {
            if (empty($detailsByType[$type])) {
                continue;
            }

            $details = [];
            foreach ($detailsByType[$type] as $detail) {
                if ($detail->module_id == $moduleId && in_array($roleId, $detail->role_ids)) {
                    $details[] = $detail->only(['id', 'title', 'description']);
                }
            }

            $data[] = [
                'label' => $label,
                'details' => $details,
            ];
        }

        return $data;
    }

    private static function findPage(int $applicationId, Module $module, string $roleCode, string $slug = '', bool $isAsset = false)
    {
        $path = 'changelogs/' . $applicationId . '/' . $module->module_code . '/' . $roleCode;
        if (empty($slug)) {
            return $path;
        }

        $path .= '/' . $slug . '.json';
        if (!$isAsset) {
            return $path;
        }

        // cek terlebih dahulu
        if (!Storage::disk('public')->exists($path)) {
            return null;
        }

        return asset('storage/' . $path);
    }

    /**
     * Path file list JSON: changelogs/{appId}/{moduleCode}/{roleCode}/list.json
     */
    private static function getListJsonPath(int $applicationId, Module $module, string $roleCode): string
    {
        return self::findPage($applicationId, $module, $roleCode) . '/list.json';
    }

    /**
     * Bangun dan tulis list.json untuk kombinasi (applicationId, moduleId, roleId).
     * Dipanggil saat saveCache agar GET /changelogs bisa baca dari file.
     */
    private static function buildAndWriteListJson(int $applicationId, int $moduleId, int $roleId, array $dataCache): void
    {
        $module = $dataCache['modules'][$applicationId][$moduleId] ?? null;
        $roleCode = $dataCache['roles'][$roleId] ?? null;
        if (!$module || !$roleCode) {
            return;
        }

        $changelogIds = ChangelogDetail::where('module_id', $moduleId)
            ->whereRaw('? = any(role_ids)', [$roleId])
            ->pluck('changelog_id')
            ->unique()
            ->values()
            ->all();

        if (empty($changelogIds)) {
            return;
        }

        $changelogs = Changelog::whereIn('id', $changelogIds)
            ->where('is_published', true)
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->get(['id', 'slug', 'release_date', 'version', 'description', 'platform']);

        $list = $changelogs->map(function ($c) {
            return [
                'id' => $c->id,
                'slug' => $c->slug,
                'release_date' => $c->release_date,
                'version' => $c->version,
                'description' => $c->description,
                'platform' => $c->platform,
                'release_date_format' => Carbon::parse($c->release_date)->translatedFormat('j F Y'),
            ];
        })->values()->all();

        $listPath = self::getListJsonPath($applicationId, $module, $roleCode);
        Storage::disk('public')->put($listPath, json_encode($list, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Get user and module.
     * 
     * @param string $moduleCode
     * @return array
     */
    private function getUserAndModule(string $moduleCode): array
    {
        $user = $this->auth['user'];

        // Jika client tidak aktif maka throw exception
        if (!$user?->client->is_active) {
            $this->exceptNotFound();
        };

        // Harus ada application role
        if (!$user->role->role_id) {
            $this->exceptNotFound();
        }

        // Harus ada module
        $module = Module::where('application_id', $this->auth['application']->id)
            ->where('module_code', $moduleCode)
            ->select(['id', 'application_id', 'module_code'])
            ->first();
        if (!$module) {
            $this->exceptNotFound();
        }

        return [$user, $module];
    }

    /**
     * Except not found.
     * 
     * @throws Exception
     */
    private function exceptNotFound(): Exception
    {
        throw new \Exception('Changelog not found!', 404);
    }
}
