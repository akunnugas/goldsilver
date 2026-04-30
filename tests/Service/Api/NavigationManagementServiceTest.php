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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class NavigationManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\Api\NavigationManagementService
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
            'module_id' => $this->module->id,
            'role_keyword' => json_encode(['adm', 'super']),
        ]);
        // add one navigation that not be published
        Navigation::factory()->create([
            'module_id' => $this->module->id,
            'role_keyword' => json_encode(['adm']),
            'is_published' => false,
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

        // set up auth by service
        $this->auth = [];
        $this->auth['application'] = $this->applicationRole->application;
        $this->auth['user'] = ApplicationUser::factory()->create([
            'application_id' => $this->applicationRole->application_id,
        ]);
        $role = ApplicationUsersRole::factory()->create([
            'application_user_id' => $this->auth['user']->id,
            'role_code' => 'super_admin',
        ]);
        $role->role_name = 'Super Admin';
        $this->auth['user']->role = $role;
        $this->service = NavigationManagementService::create($this->auth);
    }

    protected function updateClientActive(bool $isActive = true)
    {
        $this->auth['user']->client->is_active = $isActive;
        $this->auth['user']->client->save();
    }

    public function test_get_navigations()
    {
        $navigations = $this->service->getNavigations(
            $this->module->module_code,
            $this->applicationRole->application_id,
            1,
            10
        );

        $this->assertNotEmpty($navigations);
    }

    public function test_get_navigation_with_user_progress()
    {
        $navigations = $this->service->getNavigationWithUserProgress(
            $this->module->module_code,
            1,
            10,
        );

        $this->assertNotEmpty($navigations);
        foreach ($navigations as $navigation) {
            $this->assertArrayHasKey('progress', $navigation);
        }
    }

    public function test_get_navigation_with_user_progress_that_be_return_empty()
    {
        $navigations = $this->service->getNavigationWithUserProgress(
            $this->faker->password(16),
            1,
            10,
        );

        $this->assertEmpty($navigations);
    }

    public function test_get_navigation_with_user_progress_that_be_return_empty_if_client_not_active()
    {
        $this->updateClientActive(false);

        $navigations = $this->service->getNavigationWithUserProgress(
            $this->faker->password(16),
            1,
            10,
        );

        $this->assertEmpty($navigations);
    }

    public function test_get_navigation_with_user_progress_without_pagination()
    {
        $navigations = $this->service->getNavigationWithUserProgress(
            $this->module->module_code,
            null,
            null,
        );

        $this->assertNotEmpty($navigations);
    }

    public function test_get_navigation_with_null_navigation_steps_user_progress()
    {
        StepProgress::query()->delete();
        NavigationStep::query()->delete();

        $navigations = $this->service->getNavigationWithUserProgress(
            $this->module->module_code,
            1,
            10,
        );

        $this->assertNotEmpty($navigations);
        foreach ($navigations as $navigation) {
            $this->assertArrayHasKey('progress', $navigation);
            $this->assertEquals(0, $navigation['progress']['percentage']);
        }
    }

    public function test_find_or_generate_navigation()
    {
        $navigation = $this->service->findOrGenerateNavigation(
            $this->navigations->first()->id,
        );

        $this->assertNotEmpty($navigation);
        $this->assertNotEmpty($navigation['steps']);
        $this->assertArrayHasKey('is_done', $navigation['steps'][0]);
    }

    public function test_cannot_find_or_generate_navigation_if_navigation_not_published()
    {
        $unpublished = Navigation::where('is_published', false)->first();
        $this->expectException(\Exception::class);
        $this->service->findOrGenerateNavigation(
            $unpublished->id,
        );
    }

    public function test_cannot_find_or_generate_navigation_if_client_not_active()
    {
        $this->updateClientActive(false);
        $unpublished = Navigation::where('is_published', false)->first();
        $this->expectException(\Exception::class);
        $this->service->findOrGenerateNavigation(
            $unpublished->id,
        );
    }

    public function test_cannot_find_or_generate_navigation_if_navigation_not_found()
    {
        $this->expectException(\Exception::class);
        $this->service->findOrGenerateNavigation(5);
    }

    public function test_reset_navigation()
    {
        $this->service->findOrGenerateNavigation(
            $this->navigations->first()->id,
        );

        StepProgress::query()->update([
            'is_done' => true,
        ]);

        $navigation = $this->service->resetNavigation(
            $this->navigations->first()->id,
        );

        $this->assertNotEmpty($navigation);
        $this->assertFalse($navigation[0]['is_done']);
    }

    public function test_cannot_reset_navigation_if_navigation_not_found()
    {
        $this->expectException(\Exception::class);
        $this->service->resetNavigation(5);
    }

    public function test_cannot_reset_navigation_if_client_not_active()
    {
        $this->updateClientActive(false);
        $this->expectException(\Exception::class);
        $this->service->resetNavigation(5);
    }
}
