<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ChangelogDetail;
use App\Models\Knowledgebase\Changelog;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\View;
use App\Services\Api\ChangelogManagementService as ApiChangelogService;

class ChangelogManagementService extends Service
{
    /**
     * Ambil data changelog.
     * 
     * @param int $applicationId
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getChangelogs(int $applicationId, int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $changelogs = Changelog::with('author')
            ->filterPage($filter)
            ->where('application_id', $applicationId)
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $changelogs->paginate($limit, ['*'], 'page', $page);
        }

        return $changelogs->get();
    }

    /**
     * Ambil data changelog by id
     * 
     * @param int id
     * @return Changelog
     */
    public static function getChangelogById(int $id): Changelog
    {
        $changelog = Changelog::with('changelogDetails')->findOrFail($id);

        return $changelog;
    }

    /**
     * Buatkan changelog baru.
     * 
     * @param array $data
     * @return Changelog
     */
    public static function createChangelog($data): Changelog
    {
        // Generate slug dari versi changelog (bukan dari input slug)
        $data['slug'] = Str::slug($data['version'].'-'.now()->format('YmdHis'));

        // Pastikan field is_published selalu ada (wajib oleh ModelValidation)
        if (! array_key_exists('is_published', $data)) {
            $data['is_published'] = false;
        }

        DB::beginTransaction();

        $details = array_values($data['details'] ?? []);
        unset($data['details']);

        $changelog = Changelog::create($data);

        $details = array_filter($details, function ($row) {
            $moduleId = $row['module_id'] ?? null;
            $title = trim((string) ($row['title'] ?? ''));
            return ! empty($moduleId) && $title !== '';
        });
        foreach ($details as $k => $row) {
            $changelog->changelogDetails()->create([
                'module_id' => $row['module_id'] ?? null,
                'role_ids' => static::normalizeRoleIds($row['role_ids'] ?? []),
                'title' => $row['title'] ?? '',
                'type' => $row['type'] ?? 'new_feature',
                'sort_order' => $k,
                'description' => $row['description'] ?? null,
                'created_by' => $data['created_by'] ?? null,
                'updated_by' => $data['updated_by'] ?? null,
            ]);
        }

        DB::commit();

        return $changelog;
    }
    
    /**
     * Update changelog.
     * 
     * @param int $id
     * @param array $data
     * @return Changelog
     */
    public static function updateChangelog(int $id, array $data = []): Changelog
    {
        DB::beginTransaction();

        //Update changelog.
        $changelog = Changelog::findOrFail($id);

        if (isset($data['details'])) {
            $details = array_values($data['details']);
            $details = array_filter($details, function ($row) {
                $moduleId = $row['module_id'] ?? null;
                $title = trim((string) ($row['title'] ?? ''));
                return ! empty($moduleId) && $title !== '';
            });
            $detailIds = [];
            foreach ($details as $k => $row) {
                $payload = [
                    'changelog_id' => $changelog->id,
                    'module_id' => $row['module_id'] ?? null,
                    'role_ids' => static::normalizeRoleIds($row['role_ids'] ?? []),
                    'title' => $row['title'] ?? '',
                    'type' => $row['type'] ?? 'new_feature',
                    'sort_order' => $k,
                    'description' => $row['description'] ?? null,
                    'updated_by' => $data['updated_by'] ?? null,
                ];
                if (! empty($row['id'])) {
                    $detail = ChangelogDetail::where('changelog_id', $changelog->id)->find($row['id']);
                    if ($detail) {
                        $detail->update($payload);
                        $detailIds[] = $detail->id;
                    } else {
                        $detail = $changelog->changelogDetails()->create($payload);
                        $detailIds[] = $detail->id;
                    }
                } else {
                    $payload['created_by'] = $data['updated_by'] ?? null;
                    $detail = $changelog->changelogDetails()->create($payload);
                    $detailIds[] = $detail->id;
                }
            }
            if ($detailIds !== []) {
                ChangelogDetail::where('changelog_id', $changelog->id)
                    ->whereNotIn('id', $detailIds)
                    ->delete();
            } else {
                ChangelogDetail::where('changelog_id', $changelog->id)->delete();
            }
        }

        unset($data['details']);
        $changelog->update($data);

        DB::commit();
        return $changelog;
    }

    /**
     * Normalize role_ids to array of integers for Postgres array.
     */
    protected static function normalizeRoleIds($roleIds): array
    {
        if (! is_array($roleIds)) {
            $roleIds = $roleIds ? [$roleIds] : [];
        }

        return array_values(array_map('intval', array_filter($roleIds)));
    }
    
    /**
     * Generate halaman statis public /changelog (full SSG).
     * Menulis HTML ke storage/app/public/changelog-public/{applicationId}/.
     *
     * @param int|null $applicationId Jika null, generate untuk semua application yang punya changelog published.
     */
    public static function generatePublicChangelogPages(?int $applicationId = null): void
    {
        if ($applicationId) {
            $app = Application::find($applicationId);
            if (! $app) {
                return;
            }
            $appIds = [$app->id];
        } else {
            $appIds = Changelog::where('is_published', true)->distinct()->pluck('application_id')->toArray();
        }

        $perPage = 10;
        $baseDir = 'changelog-public';

        foreach ($appIds as $appId) {
            $modules = Module::where('application_id', $appId)->orderBy('name')->get(['id', 'module_code', 'name']);
            Storage::disk('public')->makeDirectory($baseDir . '/' . $appId);

            $queryAll = Changelog::with(['changelogDetails' => fn ($q) => $q->orderBy('sort_order')])
                ->where('application_id', $appId)
                ->where('is_published', true)
                ->orderByDesc('release_date')
                ->orderByDesc('id');
            $totalAll = $queryAll->count();
            $lastPageAll = (int) ceil($totalAll / $perPage) ?: 1;

            for ($page = 1; $page <= $lastPageAll; $page++) {
                $query = clone $queryAll;
                $changelogs = $query->paginate($perPage, ['*'], 'page', $page);
                $changelogs->setPath(url('/changelog'));
                $changelogs->appends(['application_id' => $appId]);

                $request = Request::create(url('/changelog'), 'GET', array_filter(['application_id' => $appId, 'page' => $page]));
                $previous = app()->bound('request') ? request() : null;
                app()->instance('request', $request);

                $html = View::make('pages.changelog-public', [
                    'changelogs' => $changelogs,
                    'modules' => $modules,
                    'currentModule' => null,
                    'applicationId' => $appId,
                ])->render();

                if ($previous) {
                    app()->instance('request', $previous);
                }

                $filename = $page === 1 ? 'index.html' : 'page-' . $page . '.html';
                Storage::disk('public')->put($baseDir . '/' . $appId . '/' . $filename, $html);
            }

            foreach ($modules as $module) {
                $queryModule = Changelog::with(['changelogDetails' => fn ($q) => $q->orderBy('sort_order')])
                    ->where('application_id', $appId)
                    ->where('is_published', true)
                    ->whereHas('changelogDetails.module', fn ($q) => $q->where('module_code', $module->module_code))
                    ->orderByDesc('release_date')
                    ->orderByDesc('id');
                $totalModule = $queryModule->count();
                $lastPageModule = (int) ceil($totalModule / $perPage) ?: 1;

                for ($page = 1; $page <= $lastPageModule; $page++) {
                    $changelogs = (clone $queryModule)->paginate($perPage, ['*'], 'page', $page);
                    $changelogs->setPath(url('/changelog'));
                    $changelogs->appends(['application_id' => $appId, 'module' => $module->module_code]);

                    $request = Request::create(url('/changelog'), 'GET', array_filter(['application_id' => $appId, 'module' => $module->module_code, 'page' => $page]));
                    $previous = app()->bound('request') ? request() : null;
                    app()->instance('request', $request);

                    $html = View::make('pages.changelog-public', [
                        'changelogs' => $changelogs,
                        'modules' => $modules,
                        'currentModule' => $module->module_code,
                        'applicationId' => $appId,
                    ])->render();

                    if ($previous) {
                        app()->instance('request', $previous);
                    }

                    $filename = $page === 1 ? $module->module_code . '.html' : $module->module_code . '-page-' . $page . '.html';
                    Storage::disk('public')->put($baseDir . '/' . $appId . '/' . $filename, $html);
                }
            }

            // Generate halaman detail untuk setiap changelog yang published
            $allChangelogs = Changelog::with(['changelogDetails' => fn ($q) => $q->orderBy('sort_order'), 'changelogDetails.module'])
                ->where('application_id', $appId)
                ->where('is_published', true)
                ->get();

            $publishedSlugs = [];
            foreach ($allChangelogs as $changelog) {
                $publishedSlugs[] = $changelog->slug;
                $request = Request::create(url('/changelog/' . $changelog->slug), 'GET');
                $previous = app()->bound('request') ? request() : null;
                app()->instance('request', $request);

                $html = View::make('pages.changelog-detail-public', [
                    'changelog' => $changelog,
                ])->render();

                if ($previous) {
                    app()->instance('request', $previous);
                }

                $filename = $changelog->slug . '.html';
                Storage::disk('public')->put($baseDir . '/' . $appId . '/' . $filename, $html);
            }

            // Cleanup: hapus file detail yang tidak lagi diperlukan (changelog sudah tidak published atau dihapus)
            $detailDir = $baseDir . '/' . $appId;
            if (Storage::disk('public')->exists($detailDir)) {
                $allFiles = Storage::disk('public')->files($detailDir);
                foreach ($allFiles as $file) {
                    $filename = basename($file);
                    // Skip file list (index.html, page-N.html, {module}.html, {module}-page-N.html)
                    if ($filename === 'index.html' || preg_match('/^page-\d+\.html$/', $filename)) {
                        continue;
                    }
                    // Cek apakah ini file module (format: {module_code}.html atau {module_code}-page-N.html)
                    $isModuleFile = false;
                    foreach ($modules as $module) {
                        if ($filename === $module->module_code . '.html' || preg_match('/^' . preg_quote($module->module_code, '/') . '-page-\d+\.html$/', $filename)) {
                            $isModuleFile = true;
                            break;
                        }
                    }
                    if ($isModuleFile) {
                        continue;
                    }
                    // Jika file adalah detail page (format: {slug}.html), cek apakah slug masih published
                    $slug = str_replace('.html', '', $filename);
                    if (!in_array($slug, $publishedSlugs)) {
                        Storage::disk('public')->delete($file);
                    }
                }
            }

            // Generate file JSON changelog (list.json + {slug}.json) seperti static HTML
            ApiChangelogService::generateChangelogJsonFiles($appId);
        }
    }

    /**
     * Publish changelog.
     * 
     * @param int $id
     * @return Changelog
     */
    public static function publish(int $id): Changelog
    {
        $changelog = Changelog::findOrFail($id);
        $changelog->update(['is_published' => true]);

        ApiChangelogService::saveCache($id);
        static::generatePublicChangelogPages($changelog->application_id);

        return $changelog;
    }

    /**
     * Unpublish changelog.
     * 
     * @param int $id
     * @return Changelog
     */
    public static function unpublish(int $id): Changelog
    {
        $changelog = Changelog::findOrFail($id);
        $appId = $changelog->application_id;
        $changelog->update(['is_published' => false]);

        ApiChangelogService::clearCache();
        static::generatePublicChangelogPages($appId);

        return $changelog;
    }

    /**
     * Hapus changelog.
     * 
     * @param int $id
     * @return void
     */
    public static function deleteChangelog(int $id): void
    {
        $changelog = Changelog::findOrFail($id);

        // Cek apakah navigasi sudah dipublish.
        if ($changelog->is_published) {
            throw new \Exception('Changelog tidak bisa dihapus karena sudah dipublish.');
        }

        $changelog->delete();
    }
}