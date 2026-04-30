<?php

namespace App\Helpers\Traits;

use App\Models\ApplicationUserLog;
use Browser;

trait UserLog
{
    /**
     * Simpan log user
     * 
     * @param array|null $payload
     * @param string $action
     */
    public static function putLog(string $action, array|null $payload = null)
    {
        $log = self::getLog($action);

        ApplicationUserLog::create([
            ...$log->toArray(),
            'act_payload' => json_encode($payload),
        ]);

        return $log;
    }


    /**
     * Membuat log user
     */
    protected static function getLog($action)
    {
        $log = collect([]);
        $log->put('application_user_id', request()->auth['user']?->id);
        $log->put('origin', request()->header('origin'));
        $log->put('updated_path', request()->header('X-Pathname'));
        $log->put('device', Browser::deviceType());
        $log->put('browser', Browser::browserFamily());
        $log->put('browser_version', Browser::browserVersion());
        $log->put('platform', Browser::platformName());
        $log->put('platform_version', Browser::platformVersion());
        $log->put('ip_address', request()->ip());
        $log->put('user_agent', request()->header('user-agent'));
        $log->put('last_action', $action);
        return $log;
    }
}
