<?php

namespace Tests\Service\Api;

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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class NavigationStepsManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\Api\NavigationStepsManagementService
     */
    private $service;

    /**
     * @var \App\Models\Navigation
     */
    private $navigations;

    /**
     * @var \App\Models\NavigationStep
     */
    private $navigationSteps;

    /**
     * @var \App\Models\ApplicationRole
     */
    private $applicationRole;

    /**
     * @var \App\Models\Module
     */
    private $module;

    /**
     * @var \App\Models\ApplicationUser
     */
    private $auth;

    protected function setUp(): void
    {
        parent::setUp();

        $this->applicationRole = ApplicationRole::factory()->create();
        $this->module = Module::factory()->create([
            'application_id' => $this->applicationRole->application_id,
        ]);
        $this->navigations = Navigation::factory()->count(5)->create([
            'module_id' => $this->module->id
        ]);
        foreach ($this->navigations as $navigation) {
            NavigationStep::factory()->count(10)->create([
                'navigation_id' => $navigation->id,
            ]);
            ApplicationRolesNavigation::factory()->create([
                'application_role_id' => $this->applicationRole->id,
                'navigation_id' => $navigation->id,
            ]);
        }
        $this->navigationSteps = NavigationStep::all();

        $this->auth = $this->makeUser();
        $differentCreds = $this->makeUser();

        // generated StepProgress with NavigationManagementService
        NavigationManagementService::create($this->auth)->findOrGenerateNavigation(
            $this->navigations->first()->id,
        );

        // generated StepProgress with NavigationManagementService in different credentials
        NavigationManagementService::create($differentCreds)->findOrGenerateNavigation(
            $this->navigations->first()->id,
        );

        // set up service
        $this->service = NavigationStepsManagementService::create($this->auth);
    }

    protected function makeUser()
    {
        // set up auth by service
        $auth = [];
        $auth['application'] = $this->applicationRole->application;
        $auth['user'] = ApplicationUser::factory()->create([
            'application_id' => $this->applicationRole->application_id,
        ]);
        $role = ApplicationUsersRole::factory()->create([
            'application_user_id' => $auth['user']->id,
            'role_code' => $this->applicationRole->role_code,
        ]);
        $auth['user']->role = $role;
        return $auth;
    }

    protected function updateClientActive(bool $isActive = true)
    {
        $this->auth['user']->client->is_active = $isActive;
        $this->auth['user']->client->save();
    }

    public function test_user_check_navigation_step()
    {
        $result = $this->service->userCheckNavigationStep(StepProgress::first()->id);

        $this->assertTrue($result['is_done']);
    }

    public function test_user_cannot_check_navigation_step_if_not_hers()
    {
        $step = StepProgress::with('usersRole')->whereHas('usersRole', function($query) {
            $query->where('application_user_id', '<>', $this->auth['user']->id);
        })->first();
        $this->expectException(\Exception::class);

        $this->service->userCheckNavigationStep($step->id);
    }

    public function test_user_cannot_check_navigation_step_if_client_not_active()
    {
        $this->updateClientActive(false);
        $this->expectException(\Exception::class);

        $this->service->userCheckNavigationStep(StepProgress::first()->id);
    }

    public function test_user_unchecked_navigation_step()
    {
        $result = $this->service->userUncheckedNavigationStep(StepProgress::first()->id);

        $this->assertFalse($result['is_done']);
    }

    public function test_user_cannot_unchecked_navigation_step_if_client_not_active()
    {
        $this->updateClientActive(false);
        $this->expectException(\Exception::class);

        $this->service->userUncheckedNavigationStep(StepProgress::first()->id);
    }

    public function test_user_cannot_unchecked_navigation_step_if_not_hers()
    {
        $step = StepProgress::with('usersRole')->whereHas('usersRole', function($query) {
            $query->where('application_user_id', '<>', $this->auth['user']->id);
        })->first();
        $this->expectException(\Exception::class);

        $this->service->userUncheckedNavigationStep($step->id);
    }

    public function test_user_check_navigation_steps()
    {
        $results = $this->service->userCheckNavigationSteps(
            StepProgress::get()->pluck('id')->toArray(),
        );

        foreach ($results as $result) {
            $this->assertTrue($result['is_done']);
        }
    }

    public function test_user_cannot_check_navigation_steps_if_client_not_active()
    {
        $this->updateClientActive(false);
        $this->expectException(\Exception::class);

        $this->service->userCheckNavigationSteps([StepProgress::first()->id]);
    }
}
