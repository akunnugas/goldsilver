<?php

namespace App\Services;

use App\Models\Application;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class ApplicationManagementService extends Service
{
    /**
     * Ambil data aplikasi.
     * 
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getApplications(int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $applications = Application::filterPage($filter)
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $applications->paginate($limit, ['*'], 'page', $page);
        }

        return $applications->get();
    }

    public static function getApplicationById(int $id)
    {
        return Application::findOrFail($id);
    }

    /**
     * Buatkan aplikasi baru.
     * 
     * @param array $data
     * @return Application
     */
    public static function createApplication($data): Application
    {
        // Jika tidak ada application_secret, maka buatkan secara otomatis.
        if (!isset($data['application_secret'])) {
            $data['application_secret'] = Str::password(10, true, true, false, false);
        }

        // Jika tidak ada application_id, maka buatkan secara otomatis.
        if (!isset($data['application_id'])) {
            $data['application_id'] = (string) Str::uuid();
        }

        $data['created_by'] = auth()->user()->id ?? null;

        DB::beginTransaction();

        if (isset($data['logo'])) {
            $folderName = 'public/applications';
            // Rubah nama file logo.
            $originalExt = $data['logo']->getClientOriginalExtension();
            $hashedName = preg_replace('/\s+/', '', strtolower($data['name']))
                . '-' . Carbon::now()->format('YmdHms') . Str::random(7)
                . '.' . $originalExt;

            // Simpan logo aplikasi.
            Storage::putFileAs($folderName, $data['logo'], $hashedName);
            if (Storage::getDefaultDriver() == 's3') {
                $data['logo_url'] = Storage::url($folderName . '/' . $hashedName);
                Storage::setVisibility($folderName . '/' . $hashedName, 'public');
            } else {
                $data['logo_url'] = URL::asset('storage/applications/' . $hashedName);
            }
        }

        // Buatkan aplikasi baru.
        $application = Application::create($data);
        DB::commit();
        return $application;
    }

    /**
     * Update aplikasi.
     * 
     * @param array $data
     * @return Application
     */
    public static function updateApplication(int $id, array $data): Application
    {
        $application = Application::findOrFail($id);

        DB::beginTransaction();
        if (isset($data['logo'])) {
            $folderName = 'public/applications';
            // Rubah nama file logo.
            $originalExt = $data['logo']->getClientOriginalExtension();
            $hashedName = preg_replace('/\s+/', '', strtolower($data['name']))
                . '-' . Carbon::now()->format('YmdHms') . Str::random(7)
                . '.' . $originalExt;

            // Hapus logo aplikasi yang lama.
            $oldFilePath = $folderName . '/' . basename($application->logo_url);
            if (Storage::exists($oldFilePath)) {
                Storage::delete($oldFilePath);
            }

            // Simpan logo aplikasi.
            Storage::putFileAs($folderName, $data['logo'], $hashedName);
            if (Storage::getDefaultDriver() == 's3') {
                $data['logo_url'] = Storage::url($folderName . '/' . $hashedName);
                Storage::setVisibility($folderName . '/' . $hashedName, 'public');
            } else {
                $data['logo_url'] = URL::asset('storage/applications/' . $hashedName);
            }
        }

        // Update aplikasi.
        $application->update($data);
        DB::commit();

        return $application;
    }

    /**
     * Hapus aplikasi.
     * 
     * @param int $id
     * @return void
     */
    public static function deleteApplication($id): void
    {
        $application = Application::findOrFail($id);

        // Cek apakah aplikasi punya relasi dengan modul.
        if ($application->modules()->count() > 0) {
            throw new \Exception('Aplikasi tidak bisa dihapus karena sudah memiliki modul.');
        }

        // Hapus logo aplikasi.
        $folderName = 'public/applications';
        $oldFilePath = $folderName . '/' . basename($application->logo_url);
        if (Storage::exists($oldFilePath)) {
            Storage::delete($oldFilePath);
        }

        $application->delete();
    }
}
