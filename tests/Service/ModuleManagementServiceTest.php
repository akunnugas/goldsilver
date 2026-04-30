<?php

namespace Tests\Service;

use App\Models\Application;
use App\Models\Navigation;
use App\Services\ModuleManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ModuleManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\ModuleManagementService
     */
    private $service;

    /**
     * @var \App\Models\Application
     */
    private $application;

    /**
     * @var \App\Models\Navigation
     */
    private $navigation;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = ModuleManagementService::create();
        $this->application = Application::factory()->create();
        $this->navigation = Navigation::factory()->create();

        $this->data = [
            'name' => $this->faker->name,
            'application_id' => $this->application->id,
            'module_code' => $this->faker->word,
            'base_path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
        ];
    }

    public function test_get_modules()
    {
        $this->service->createModule($this->data);

        $modules = $this->service->getModules(
            applicationId: $this->application->id,
        );

        $this->assertNotEmpty($modules);
    }

    public function test_get_modules_with_pagination()
    {
        $this->service->createModule($this->data);

        $modules = $this->service->getModules(
            applicationId: $this->application->id,
            page: 1,
            limit: 10,
        );

        $this->assertNotEmpty($modules);
        $this->assertTrue($modules instanceof \Illuminate\Pagination\LengthAwarePaginator);
    }

    public function test_create_module()
    {
        $this->service->createModule($this->data);

        $this->assertDatabaseHas('modules', $this->data);
    }

    public function test_get_module_by_id()
    {
        $module = $this->service->createModule($this->data);

        $module = $this->service->getModuleById($module->id);

        $this->assertNotEmpty($module);
    }

    public function test_update_module()
    {
        $module = $this->service->createModule($this->data);

        $this->data['name'] = $this->faker->name;
        $this->data['module_code'] = $this->faker->word;
        $this->data['base_path'] = '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4)));

        $this->service->updateModule($module->id, $this->data);

        $this->assertDatabaseHas('modules', $this->data);
    }

    public function test_delete_module()
    {
        $module = $this->service->createModule($this->data);

        $this->service->deleteModule($module->id);

        $this->assertSoftDeleted('modules', $this->data);
    }

    public function test_cannot_delete_module_if_has_navigation()
    {
        $this->expectException(\Exception::class);
        $this->service->deleteModule($this->navigation->module_id);
    }
}
