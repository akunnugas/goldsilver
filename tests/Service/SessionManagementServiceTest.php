<?php

namespace Tests\Service;

use App\Models\Application;
use App\Models\User;
use App\Services\SessionManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class SessionManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\SessionManagementService
     */
    private $service;

    /**
     * @var \App\Models\Application
     */
    private $application;

    /**
     * @var \App\Models\User
     */
    private $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = SessionManagementService::create();
        $this->application = Application::factory()->create();
        $this->user = User::factory()->create();
    }

    public function test_set_application_session()
    {
        $this->actingAs($this->user);
        $this->service->setApplicationSession($this->application->id, $this->application->id);

        $this->assertNotNull(session()->get('active-application'));
        $this->assertNotNull(session()->get('navigation-guide'));
    }

    public function test_unset_application_session()
    {
        $this->actingAs($this->user)
            ->withSession([
                'active-application' => $this->application,
                'navigation-guide' =>  [
                    '_token' => $this->faker->randomNumber(9),
                    '_application' => $this->application
                ]
            ]);

        $this->service->unsetApplicationSession();

        $this->assertNull(session()->get('active-application'));
        $this->assertNull(session()->get('navigation-guide'));
    }
}
