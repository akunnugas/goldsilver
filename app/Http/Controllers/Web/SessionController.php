<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ApplicationManagementService;
use App\Services\SessionManagementService;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function setApplication($application, Request $request)
    {
        if ((int) $application === 0) {
            $application = (int) $request->application;
        }

        SessionManagementService::setApplicationSession($application);

        return redirect()->intended();
    }

    public function unsetApplication()
    {
        SessionManagementService::unsetApplicationSession();

        return redirect()->intended();
    }
}
