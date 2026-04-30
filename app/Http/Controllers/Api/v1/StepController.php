<?php

namespace App\Http\Controllers\Api\v1;

use App\Helpers\Traits\UserLog;
use App\Http\Controllers\Api\ApiController;
use App\Models\ApplicationUserLog;
use App\Services\Api\NavigationStepsManagementService;
use Illuminate\Http\Request;

class StepController extends ApiController
{
    use UserLog;

    /**
     * Membuat status step user tercentang
     */
    public function checkStep($id)
    {
        $service = NavigationStepsManagementService::create($this->auth());

        // User melakukan check pada navigation step.
        $this->data = $service->userCheckNavigationStep($id);
        $this->message = 'Step checked successfully';

        // put user log
        static::putLog(ApplicationUserLog::CHECK_STEP, [
            'resource' => 'navigation_step',
            'data' => [
                'id' => $id,
            ]
        ]);

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }

    /**
     * Membuat status step user tidak tercentang
     */
    public function uncheckStep($id)
    {
        $service = NavigationStepsManagementService::create($this->auth());

        // User melakukan check pada navigation step.
        $this->data = $service->userUncheckedNavigationStep($id);
        $this->message = 'Step unchecked successfully';

        // put user log
        static::putLog(ApplicationUserLog::UNCHECK_STEP, [
            'resource' => 'navigation_step',
            'data' => [
                'id' => $id,
            ]
        ]);

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }

    /**
     * Membuat status step user tercentang beberapa step sekaligus
     */
    public function checkManySteps(Request $request)
    {
        // valiate ids harus json array
        $this->validate($request, [
            'ids' => 'required|json',
        ]);

        $ids = json_decode($request->ids);
        $service = NavigationStepsManagementService::create($this->auth());

        // User melakukan check beberapa pada navigation step.
        $this->data = $service->userCheckNavigationSteps($ids);
        $this->message = 'Steps checked successfully';

        // put user log
        static::putLog(ApplicationUserLog::CHECK_MANY_STEPS, [
            'resource' => 'navigation_step',
            'data' => [
                'ids' => $ids,
            ]
        ]);

        // Mengembalikan response berupa json.
        return $this->getJsonResponse();
    }
}
