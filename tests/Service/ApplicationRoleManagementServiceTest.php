<?php

namespace Tests\Service;

use App\Models\Application;
use App\Models\ApplicationRolesNavigation;
use App\Models\Navigation;
use App\Services\ApplicationRoleManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApplicationRoleManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\ApplicationRoleManagementService
     */
    private $service;

    /**
     * @var \App\Models\Application
     */
    private $application;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = ApplicationRoleManagementService::create();
        $this->application = Application::factory()->create();

        $this->data = [
            'name' => $this->faker->name,
            'role_code' => $this->faker->name,
            'application_id' => $this->application->id,
        ];
    }

    public function test_get_application_roles()
    {
        $this->service->createApplicationRole($this->data);

        $applicationRoles = $this->service->getApplicationRoles(
            applicationId: $this->application->id,
        );

        $this->assertNotEmpty($applicationRoles);
    }

    public function test_get_application_roles_with_pagination()
    {
        $this->service->createApplicationRole($this->data);

        $applicationRoles = $this->service->getApplicationRoles(
            applicationId: $this->application->id,
            page: 1,
            limit: 10,
        );

        $this->assertNotEmpty($applicationRoles);
        $this->assertTrue($applicationRoles instanceof \Illuminate\Pagination\LengthAwarePaginator);
    }

    public function test_create_application_role()
    {
        $this->service->createApplicationRole($this->data);

        $this->assertDatabaseHas('application_roles', $this->data);
    }

    public function test_get_application_role_by_id()
    {
        $applicationRole = $this->service->createApplicationRole($this->data);

        $applicationRoleById = $this->service->getApplicationRoleById($applicationRole->id);

        $this->assertEquals($applicationRole->id, $applicationRoleById->id);
    }

    public function test_update_application_role()
    {
        $applicationRole = $this->service->createApplicationRole($this->data);

        $this->data['name'] = $this->faker->name;
        $this->data['role_code'] = $this->faker->name;
        $this->data['application_id'] = $this->application->id;

        $this->service->updateApplicationRole($applicationRole->id, $this->data);

        $this->assertDatabaseHas('application_roles', $this->data);
    }

    public function test_delete_application_role()
    {
        $applicationRole = $this->service->createApplicationRole($this->data);

        $this->service->deleteApplicationRole($applicationRole->id);

        $this->assertSoftDeleted('application_roles', $this->data);
    }

    public function test_cannot_delete_application_role_if_reference_by_navigation()
    {
        $this->expectException(\Exception::class);
        $applicationRole = $this->service->createApplicationRole($this->data);

        $navigation = Navigation::factory()->create();
        ApplicationRolesNavigation::factory()->create([
            'application_role_id' => $applicationRole->id,
            'navigation_id' => $navigation->id,
        ]);

        $this->service->deleteApplicationRole($applicationRole->id);
    }
}
