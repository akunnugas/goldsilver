<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Api\ApiController;
use App\Services\Api\ChangelogManagementService;
use Illuminate\Http\Request;

class ChangelogController extends ApiController
{
    /**
     * Mendapatkan daftar changelog.
     */
    public function getChangelogs(Request $request)
    {
        $service = ChangelogManagementService::create($this->auth());
        $pagination = $this->getPaginationRequest($request);

        // Dapatkan changelog dari service.
        $this->data = $service->getChangelogs($request->module_code, $pagination->page, $pagination->limit);
        $this->message = 'Changelogs retrieved successfully';

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }

    /**
     * Mendapatkan changelog.
     */
    public function showChangelog(Request $request, string $id)
    {
        $service = ChangelogManagementService::create($this->auth());

        // Dapatkan changelog dari service.
        $this->data = $service->showChangelog((int) $id, $request->module_code);
        $this->message = 'Changelog retrieved successfully';

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }

    /**
     * Set baca changelog.
     */
    public function readChangelog(Request $request, string $id)
    {
        $service = ChangelogManagementService::create($this->auth());

        // Baca changelog dari service.
        $this->data = $service->readChangelog((int) $id, $request->module_code);
        $this->message = 'Changelog read successfully';

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }

    /**
     * Simpan cache dan static file.
     */
    public function saveCache(string $id)
    {
        ChangelogManagementService::saveCache($id);

        // Mengembalikan response berupa json.
        $this->message = 'Changelog caches and files saved successfully';

        return $this->getJsonResponse();
    }

    /**
     * Hapus cache dan static file.
     */
    public function clearCache()
    {
        ChangelogManagementService::clearCache();

        // Mengembalikan response berupa json.
        $this->message = 'Changelog caches and files deleted successfully';

        return $this->getJsonResponse();
    }
}
