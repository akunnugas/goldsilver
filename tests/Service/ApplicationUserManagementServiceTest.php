<?php

namespace Tests\Service;

use App\Models\ApplicationUser;
use App\Services\ApplicationUserManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApplicationUserManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\ApplicationUserManagementService
     */
    private $service;

    /**
     * @var \App\Models\ApplicationUser
     */
    private $applicationUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = ApplicationUserManagementService::create();
        $this->applicationUser = ApplicationUser::factory()->create();
    }

    public function test_get_application_users()
    {
        $applicationUsers = $this->service->getApplicationUsers(
            applicationId: $this->applicationUser->application->id,
        );

        $this->assertIsObject($applicationUsers);
    }

    public function test_get_application_users_with_client_id()
    {
        $applicationUsers = $this->service->getApplicationUsers(
            applicationId: $this->applicationUser->application->id,
            clientId: $this->applicationUser->client->id
        );

        $this->assertIsObject($applicationUsers);
    }

    public function test_get_application_users_with_pagination()
    {
        $applicationUsers = $this->service->getApplicationUsers(
            applicationId: $this->applicationUser->application_id,
            page: 1,
            limit: 10
        );

        $this->assertIsObject($applicationUsers);
        $this->assertTrue($applicationUsers instanceof \Illuminate\Pagination\LengthAwarePaginator);
    }
}
