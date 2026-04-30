<?php

namespace App\Services;

use App\Models\ApplicationUser;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class ApplicationUserManagementService extends Service
{
    /**
     * Ambil data user aplikasi.
     * 
     * @param int $applicationId
     * @param int|null $clientId
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getApplicationUsers(int $applicationId, int|null $clientId =  null, int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $applicationUsers = ApplicationUser::filterPage($filter)
            ->when(isset($clientId), function ($query) use ($clientId) {
                $query->where('client_id', $clientId);
            })
            ->where('application_id', $applicationId)
            ->whereHas('userRoles.stepProgresses', function ($query) {
                $query->whereNotNull('id');
            })
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $applicationUsers->paginate($limit, ['*'], 'page', $page);
        }

        return $applicationUsers->get();
    }
}
