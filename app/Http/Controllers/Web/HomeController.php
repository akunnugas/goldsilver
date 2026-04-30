<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ApplicationManagementService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $list = [];
        $list['data'] = ApplicationManagementService::getApplications(
            sort: [['created_at', 'desc']]
        );
        $list['active-application'] = session()->get('active-application');

        return view('pages.panel.home', compact('list'));
    }
}
