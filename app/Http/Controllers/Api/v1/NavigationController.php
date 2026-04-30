<?php

namespace App\Http\Controllers\Api\v1;

use App\Helpers\Traits\UserLog;
use App\Http\Controllers\Api\ApiController;
use App\Models\ApplicationUserLog;
use App\Services\Api\ChangelogManagementService;
use App\Services\Api\NavigationManagementService;
use Illuminate\Http\Request;

class NavigationController extends ApiController
{
    use UserLog;

    /**
     * Ambil semua data navigasi berdasarkan session user.
     */
    public function getNavigations(Request $request)
    {
        $this->validate($request, [
            'module_code' => 'required|string',
        ]);

        $service = NavigationManagementService::create($this->auth());

        // Ambil data dari service.
        $this->data = $service->getNavigationWithUserProgress($request->module_code, $request->page, $request->limit);
        $this->message = 'Navigations retrieved successfully';

        // Sekalian ambil changelog.
        $service = ChangelogManagementService::create($this->auth());

        $newChangelog = $service->findLatestPage($request->module_code);
        if (!empty($newChangelog)) {
            $this->data['new_changelog'] = $newChangelog;
        }

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }

    /**
     * Ambil data step navigasi berdasarkan id.
     */
    public function showNavigations(string $id)
    {
        $service = NavigationManagementService::create($this->auth());

        // Generate navigasi user dari service.
        $this->data = $service->findOrGenerateNavigation((int) $id);
        $this->message = 'Navigation step retrieved successfully';

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }

    /**
     * Reset data step navigasi berdasarkan id.
     */
    public function resetNavigations(string $id)
    {
        $service = NavigationManagementService::create($this->auth());

        // Generate navigasi user dari service.
        $this->data = $service->resetNavigation((int) $id);
        $this->message = 'Navigation step reset successfully';

        // put user log
        static::putLog(ApplicationUserLog::RESET_NAVIGATION_STEP, [
            'resource' => 'navigations',
            'data' => [
                'id' => $id,
            ]
        ]);

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }
}
