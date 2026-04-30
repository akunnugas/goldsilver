<?php

namespace App\Services\Api;

use App\Models\StepProgress;
use App\Services\Service;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class NavigationStepsManagementService extends Service
{
    /**
     * User melakukan check pada navigation step.
     * 
     * @param int $id
     */
    public function userCheckNavigationStep($id)
    {
        $user = $this->auth['user'];
        // Jika client tidak aktif maka throw exception
        if (!$user?->client->is_active) {
            $this->exceptNotFound();
        };

        DB::beginTransaction();
        $userStepProgress = StepProgress::findOrFail($id);

        // cek apakah user memiliki role yang sama dengan role yang ada di step progress
        if ($user->role->id !== $userStepProgress->application_users_role_id) {
            throw new ModelNotFoundException();
        }

        $userStepProgress->is_done = true;

        $userStepProgress->save();
        DB::commit();

        $data = $userStepProgress->toArray();
        $data['updated_at'] = Carbon::parse($userStepProgress['updated_at'])
            ->setTimezone($user->timezone)->translatedFormat('d F Y, H:i');

        return Arr::only($data, ['id', 'is_done', 'updated_at']);
    }

    /**
     * User melakukan uncheck pada navigation step.
     * 
     * @param int $id
     */
    public function userUncheckedNavigationStep($id)
    {
        $user = $this->auth['user'];
        // Jika client tidak aktif maka throw exception
        if (!$user?->client->is_active) {
            $this->exceptNotFound();
        };

        DB::beginTransaction();
        $userStepProgress = StepProgress::findOrFail($id);

        // cek apakah user memiliki role yang sama dengan role yang ada di step progress
        if ($user->role->id !== $userStepProgress->application_users_role_id) {
            throw new ModelNotFoundException();
        }

        $userStepProgress->is_done = false;

        $userStepProgress->save();
        DB::commit();

        $data = $userStepProgress->toArray();
        $data['updated_at'] = Carbon::parse($userStepProgress['updated_at'])
            ->setTimezone($user->timezone)->translatedFormat('d F Y, H:i');

        return Arr::only($data, ['id', 'is_done', 'updated_at']);
    }

    /**
     * User melakukan check beberapa sekaligus pada navigation step.
     * 
     * @param array $ids
     */
    public function userCheckNavigationSteps(array $ids)
    {
        $user = $this->auth['user'];
        // Jika client tidak aktif maka throw exception
        if (!$user?->client->is_active) {
            $this->exceptNotFound();
        };

        DB::beginTransaction();
        $userStepProgress = StepProgress::whereIn('id', $ids)
            ->where('application_users_role_id', $user->role->id);
        $userStepProgress->update(['is_done' => true]);
        DB::commit();

        $userStepProgress = $userStepProgress->get(['id', 'is_done', 'updated_at'])
            ->map(function ($item) use ($user) {
                $parsedTime = Carbon::parse($item['updated_at'])
                    ->setTimezone($user->timezone)->translatedFormat('d F Y, H:i');
                return [
                    'id' => $item['id'],
                    'is_done' => $item['is_done'],
                    'updated_at' => $parsedTime
                ];
            });

        $data = $userStepProgress->toArray();

        return $data;
    }

    /**
     * Except not found.
     * 
     * @throws Exception
     */
    protected function exceptNotFound(): Exception
    {
        throw new \Exception('Role or Navigation not found!', 404);
    }
}
