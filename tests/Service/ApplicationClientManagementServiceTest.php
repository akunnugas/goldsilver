<?php

namespace Tests\Service;

use App\Models\ApplicationClient;
use App\Models\ApplicationRole;
use App\Models\ApplicationRolesNavigation;
use App\Models\ApplicationUser;
use App\Models\ApplicationUsersRole;
use App\Models\Module;
use App\Models\Navigation;
use App\Models\NavigationStep;
use App\Models\StepProgress;
use App\Services\Api\NavigationManagementService;
use App\Services\Api\NavigationStepsManagementService;
use App\Services\ApplicationClientManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApplicationClientManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\ApplicationClientManagementService
     */
    private $service;

    /**
     * @var \App\Models\ApplicationClient
     */
    private $applicationClient;

    /**
     * @var array
     */
    private $auth;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = ApplicationClientManagementService::create();

        // setup navigation first 
        $applicationRole = ApplicationRole::factory()->create();
        $module = Module::factory()->create([
            'application_id' => $applicationRole->application_id,
        ]);
        $navigation = Navigation::factory()->create([
            'module_id' => $module->id,
            'role_keyword' => json_encode(['adm', 'super']),
        ]);
        NavigationStep::factory()->count(10)->create([
            'navigation_id' => $navigation->id,
        ]);
        ApplicationRolesNavigation::factory()->create([
            'application_role_id' => $applicationRole->id,
            'navigation_id' => $navigation->id,
        ]);
        // setup user acting
        // set up auth by service
        $this->auth = [];
        $this->auth['application'] = $applicationRole->application;
        $this->applicationClient = ApplicationClient::factory()->create([
            'application_id' => $applicationRole->application_id,
        ]);
        $this->auth['user'] = ApplicationUser::factory()->create([
            'application_id' => $applicationRole->application_id,
            'client_id' => $this->applicationClient->id,
        ]);
        $role = ApplicationUsersRole::factory()->create([
            'application_user_id' => $this->auth['user']->id,
            'role_code' => 'super_admin',
        ]);
        $role->role_name = 'Super Admin';
        $this->auth['user']->role = $role;
        NavigationManagementService::create($this->auth)->findOrGenerateNavigation(Navigation::has('navigationSteps')->first()->id);
        NavigationStepsManagementService::create($this->auth)->userCheckNavigationSteps(StepProgress::all()->pluck('id')->toArray());
    }

    public function test_get_application_clients()
    {
        $applicationClients = $this->service->getApplicationClients(
            applicationId: $this->applicationClient->application->id
        );

        $this->assertNotEmpty($applicationClients);
    }

    public function test_get_application_clients_with_pagination()
    {
        $applicationClients = $this->service->getApplicationClients(
            applicationId: $this->applicationClient->application->id,
            page: 1,
            limit: 10
        );

        $this->assertNotEmpty($applicationClients);
        $this->assertTrue($applicationClients instanceof \Illuminate\Pagination\LengthAwarePaginator);
    }

    public function test_sync_client_from_cms()
    {
        $syncService = $this->applicationClient->application->cms_sync_service;
        session()->put('active-application', $this->applicationClient->application);

        $this->service->sync($syncService);
        $syncClients = ApplicationClient::where('sync_from', $syncService)
            ->limit(10)->get()->toArray();
        $this->assertNotEmpty($syncClients);
    }

    public function test_set_active_navigation_in_specified_client()
    {
        $syncService = $this->applicationClient->application->cms_sync_service;
        ApplicationClient::first()->update(
            [
                'sync_from' => $syncService,
                'is_active' => false
            ]
        );

        $client = ApplicationClient::where('sync_from', $syncService)
            ->first();

        $this->service->setActiveNavigation($client->id);

        $this->assertDatabaseHas(
            'application_clients',
            [
                'id' => $client->id,
                'application_id' => $client->application_id,
                'is_active' => true
            ]
        );
    }

    public function test_set_inactive_navigation_in_specified_client()
    {
        $syncService = $this->applicationClient->application->cms_sync_service;
        ApplicationClient::first()->update(
            [
                'sync_from' => $syncService,
                'is_active' => true
            ]
        );

        $client = ApplicationClient::where('sync_from', $syncService)
            ->first();

        $this->service->setInactiveNavigation($client->id);

        $this->assertDatabaseHas(
            'application_clients',
            [
                'id' => $client->id,
                'application_id' => $client->application_id,
                'is_active' => false
            ]
        );
    }

    public function test_get_client_users()
    {
        $users = $this->service->getClientUsers(
            clientId: $this->applicationClient->id,
            applicationId: $this->applicationClient->application->id,
        );

        $this->assertNotEmpty($users);
    }

    public function test_get_client_users_with_pagination()
    {
        $users = $this->service->getClientUsers(
            clientId: $this->applicationClient->id,
            applicationId: $this->applicationClient->application->id,
            page: 1,
            limit: 10
        );

        $this->assertNotEmpty($users);
        $this->assertTrue($users instanceof \Illuminate\Pagination\LengthAwarePaginator);
    }

    public function test_get_client_users_with_navigation_done()
    {
        $users = $this->service->getClientUsers(
            clientId: $this->applicationClient->id,
            applicationId: $this->applicationClient->application->id,
            withNavigationDone: true
        );

        $this->assertArrayHasKey('navigation_done_total', $users[0]->toArray());
    }

    public function test_get_application_client_by_id()
    {
        $client = $this->service->getApplicationClientById(
            $this->applicationClient->id
        );

        $this->assertIsObject($client);
    }

    public function test_get_user_progress_done_percentage()
    {
        $progress = $this->service->getUserProgressDonePercentage(
            $this->applicationClient->id,
            $this->applicationClient->application->id
        );

        $this->assertTrue($progress > 0);
    }

    public function test_get_user_navigation_done_total_by_id()
    {
        $total = $this->service->getUserNavigationDoneTotalById(
            $this->auth['user']->id,
            $this->auth['user']->role->id,
            $this->applicationClient->application->id
        );

        $this->assertTrue($total > 0);
    }
}
