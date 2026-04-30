<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Changelog extends Model
{
    public static function findLatestSlug(Module $module, ApplicationUser $user)
    {
        // mengambil changelog terakhir
        $changelog = self::findCache($module, $user);
        if (empty($changelog)) {
            return null;
        }

        // cek apakah user sudah melihat
        $exists = ChangelogRead::where('changelog_id', $changelog->id)
            ->where('module_id', $module->id)
            ->where('user_id', $user->id)
            ->where('role_id', $user->role->role_id)
            ->exists();

        return [
            'id' => $changelog->id,
            'slug' => $changelog->slug,
            'read' => $exists,
        ];
    }

    public static function saveCache(int $moduleId, string $roleCode, object $changelog)
    {
        $key = self::findCacheKey($moduleId, $roleCode);

        Cache::forever($key, $changelog);
    }

    private static function findCache(Module $module, ApplicationUser $user)
    {
        $key = self::findCacheKey($module->id, $user->role->role_code);

        $changelog = Cache::rememberForever($key, function () use ($module, $user) {
            [$sql, $param] = self::queryByUser($module, $user, true);
            $changelog = DB::select($sql, $param);

            // jika null tidak di-cache
            if (empty($changelog)) {
                return false;
            }

            return $changelog[0];
        });

        return $changelog ?: null;
    }

    public static function queryByUser(Module $module, ApplicationUser $user, $forCache = false)
    {
        if ($forCache) {
            $col = "c.id, c.slug";
        } else {
            $col = "c.id, c.version, c.release_date";
        }

        $sql = "select $col from changelogs c
                where c.is_published = true and c.application_id = ?
                and exists (
                    select 1 from changelog_details d
                    where d.changelog_id = c.id and d.module_id = ? and ? = any(d.role_ids)
                )
                order by c.release_date desc, c.id desc";
        if ($forCache) {
            $sql .= " limit 1";
        }
        $param = [$module->application_id, $module->id, $user->role->role_id];

        return [$sql, $param];
    }

    public static function clearCache(Module $module, ApplicationRole $role)
    {
        $key = self::findCacheKey($module->id, $role->role_code);

        Cache::forget($key);
    }

    private static function findCacheKey(int $moduleId, string $roleCode)
    {
        return 'chg_' . $moduleId . '_' . $roleCode;
    }
}
