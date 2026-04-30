<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationPermission;
use App\Models\Module;
use App\Models\Navigation;
use App\Models\NavigationStep;
use App\Models\ApplicationRole;
use App\Models\ApplicationRolesNavigation;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class SetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $appEnv = config()->get('app.env');
        $appUrl = config()->get('app.url');
        $appPort = config()->get('app.port');
        $appUrl = $appEnv === 'local' ? $appUrl . ':' . $appPort : $appUrl;

        $admin = User::first();

        $application = Application::create([
            'name' => 'Navigasi Menu',
            'application_id' => (string) Str::uuid(),
            'application_secret' => (string) Str::password(10, true, true, false, false),
            'created_by' => $admin->id,
        ]);

        ApplicationPermission::create([
            'application_id' => $application->id,
            'user_id' => $admin->id,
        ]);

        $module = Module::create([
            'name' => 'Modul Navigasi',
            'application_id' => $application->id,
            'module_code' => 'navigation_module',
            'base_path' => '/apps/guides',
            'created_by' => $admin->id,
        ]);

        $roles = [
            User::ROLE_ADMIN, User::ROLE_SUPERADMIN
        ];

        $applicationRoles = [];
        foreach ($roles as $i => $role) {
            $applicationRoles[] = ApplicationRole::create([
                'name' => str_replace('_', ' ', Str::title($role)),
                'role_code' => $role,
                'application_id' => $application->id,
                'created_by' => $admin->id,
            ]);
        }

        // Navigation
        $navigation = Navigation::create([
            'module_id' => $module->id,
            'order' => $i + 1,
            'title' => 'Pembuatan Skenario',
            'subtitle' => 'Ikuti panduan ini untuk menyelesaikan pembuatan skenario. Silakan centang progress setiap selesai melakukan langkah.',
            'navigation_code' => 'skenario' . '-' . Str::random(10),
            'is_published' => true,
            'created_by' => $admin->id,
        ]);

        // Navigation Step
        NavigationStep::create([
            'navigation_id' => $navigation->id,
            'name' => 'Masuk halaman skenario',
            'description' => 'Sebelum membuat modul baru, silakan masuk ke halaman skenario terlebih dahulu.',
            'order' => 1,
            'path' => '/apps/navigations',
            'created_by' => $admin->id,
        ]);

        NavigationStep::create([
            'navigation_id' => $navigation->id,
            'name' => 'Pilih modul',
            'description' => 'Setelah masuk ke halaman skenario, silakan pilih modul yang akan digunakan.',
            'order' => 2,
            'path' => '/apps/navigations',
            'created_by' => $admin->id,
        ]);

        NavigationStep::create([
            'navigation_id' => $navigation->id,
            'name' => 'Klik tombol tambah',
            'description' => 'Setelah masuk ke halaman skenario, silakan klik tombol tambah untuk membuat skenario baru.',
            'order' => 3,
            'path' => '/apps/navigations/create',
            'created_by' => $admin->id,
        ]);

        NavigationStep::create([
            'navigation_id' => $navigation->id,
            'name' => 'Isi form skenario',
            'description' => 'Isi semua form pembuatan skenario.',
            'order' => 4,
            'path' => '/apps/navigations/create',
            'created_by' => $admin->id,
        ]);

        NavigationStep::create([
            'navigation_id' => $navigation->id,
            'name' => 'Klik tombol simpan',
            'description' => 'Setelah selesai mengisi form, silakan klik tombol simpan untuk menyimpan skenario.',
            'order' => 5,
            'path' => '/apps/navigations/create',
            'created_by' => $admin->id,
        ]);

        foreach ($applicationRoles as $i => $applicationRole) {
            ApplicationRolesNavigation::create([
                'application_role_id' => $applicationRole->id,
                'navigation_id' => $navigation->id,
            ]);
        }
    }
}
