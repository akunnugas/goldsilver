<?php

namespace Tests\Service;

use App\Models\ApplicationRole;
use App\Models\Module;
use App\Services\NavigationManagementService;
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
     * @var \App\Services\NavigationManagementService
     */
    private $service;

    /**
     * @var \App\Models\ApplicationRole
     */
    private $applicationRole;

    /**
     * @var \App\Models\Module
     */
    private $module;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = NavigationManagementService::create();
        $this->applicationRole = ApplicationRole::factory()->create();
        $this->module = Module::factory()->create([
            'application_id' => $this->applicationRole->application_id,
        ]);

        $this->data = [
            'navigation_code' => null,
            'title' => $this->faker->sentence,
            'subtitle' => $this->faker->sentence,
            'order' => $this->faker->randomDigit,
            'file_url' => $this->faker->url,
            'module_id' => $this->module->id,
            'is_published' => $this->faker->boolean,
            'role_keyword' => json_encode([
                $this->faker->word(), $this->faker->word()
            ]),
        ];
    }

    public function test_get_navigations()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $data = $this->service->createNavigation($this->data);

        $navigations = $this->service->getNavigations(
            applicationId: $this->applicationRole->application_id,
            moduleId: $this->module->id,
            isPublished: $data['is_published'],
            roleId: $this->applicationRole->id,
        );

        $this->assertNotEmpty($navigations);
    }

    public function test_get_navigations_with_pagination()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $this->service->createNavigation($this->data);

        $navigations = $this->service->getNavigations(
            applicationId: $this->applicationRole->application_id,
            moduleId: $this->module->id,
            page: 1,
            limit: 10,
        );

        $this->assertNotEmpty($navigations);
        $this->assertTrue($navigations instanceof \Illuminate\Pagination\LengthAwarePaginator);
    }

    public function test_cannot_get_navigations_if_module_not_found()
    {
        $navigations = $this->service->getNavigations(
            applicationId: $this->applicationRole->application_id,
            moduleId: 5,
            page: 1,
            limit: 10,
        );

        $this->assertEmpty($navigations);
    }

    public function test_create_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $this->data['steps'] = [
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
        ];

        $createNavigation = $this->service->createNavigation($this->data);

        $this->assertDatabaseHas('navigations', [
            'navigation_code' => $createNavigation->navigation_code,
        ]);
    }

    public function test_get_navigation_by_id()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $navigation = $this->service->createNavigation($this->data);

        $navigationById = $this->service->getNavigationById($navigation->id);

        $this->assertEquals($navigation->id, $navigationById->id);
    }

    public function test_update_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $this->data['steps'] = [
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
        ];

        $navigation = $this->service->createNavigation($this->data);

        $this->data['title'] = $this->faker->sentence;

        $this->service->updateNavigation(
            id: $navigation->id,
            data: $this->data
        );

        $this->assertDatabaseHas('navigations', [
            'title' => $this->data['title'],
        ]);
    }

    public function test_publish_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $navigation = $this->service->createNavigation($this->data);

        $this->service->publish($navigation->id);

        $this->assertDatabaseHas('navigations', [
            'id' => $navigation->id,
            'is_published' => true,
        ]);
    }

    public function test_unpublish_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $navigation = $this->service->createNavigation($this->data);

        $this->service->unpublish($navigation->id);

        $this->assertDatabaseHas('navigations', [
            'id' => $navigation->id,
            'is_published' => false,
        ]);
    }

    public function test_delete_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $navigation = $this->service->createNavigation($this->data);

        $this->service->deleteNavigation($navigation->id);

        $this->assertSoftDeleted(
            'navigations',
            [
                'id' => $navigation->id,
            ]
        );
    }

    public function test_cannot_delete_navigation_if_has_steps()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $this->data['steps'] = [
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
        ];

        $navigation = $this->service->createNavigation($this->data);

        $this->expectException(\Exception::class);

        $this->service->deleteNavigation($navigation->id);
    }

    public function test_cannot_delete_navigation_if_publish()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];

        $navigation = $this->service->createNavigation($this->data);
        $this->service->publish($navigation->id);

        $this->expectException(\Exception::class);

        $this->service->deleteNavigation($navigation->id);
    }

    public function test_make_steps_in_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $this->data['steps'] = [
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
        ];

        $this->service->createNavigation($this->data);

        $this->assertDatabaseCount('navigation_steps', 2);
    }

    public function test_update_steps_in_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $defaultSteps = [
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'order' => $this->faker->randomDigit,
                'is_published' => $this->faker->boolean,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'order' => $this->faker->randomDigit,
                'is_published' => $this->faker->boolean,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
        ];

        $this->data['steps'] = $defaultSteps;
        $navigation = $this->service->createNavigation($this->data);

        $this->data['steps'] = $navigation->navigationSteps()->get()->toArray();
        // update steps
        $this->data['steps'] = array_map(
            function ($step) {
                $step['name'] = $this->faker->sentence;
                $step['description'] = $this->faker->sentence;
                $step['order'] = $this->faker->randomDigit;
                $step['is_published'] = $this->faker->boolean;
                $step['path'] = '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4)));

                return $step;
            },
            $this->data['steps']
        );

        $updatedNavigation = $this->service->updateNavigation(
            id: $navigation->id,
            data: $this->data
        );

        $this->assertNotEquals($updatedNavigation->navigationSteps()->get()->map(function ($item) {
            return [
                'name' => $item->name,
                'description' => $item->description,
                'order' => $item->order,
                'is_published' => $item->is_published,
                'path' => $item->path,
            ];
        })->toArray(), $defaultSteps);
    }

    public function test_delete_steps_in_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $defaultSteps = [
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'order' => $this->faker->randomDigit,
                'is_published' => $this->faker->boolean,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
            [
                'name' => $this->faker->sentence,
                'description' => $this->faker->sentence,
                'order' => $this->faker->randomDigit,
                'is_published' => $this->faker->boolean,
                'path' => '/' . implode('/', $this->faker->words($this->faker->numberBetween(0, 4))),
            ],
        ];

        $this->data['steps'] = $defaultSteps;

        $navigation = $this->service->createNavigation($this->data);

        unset($this->data['steps']);
        $updateNavigation = $this->service->updateNavigation($navigation->id, $this->data);

        $this->assertEmpty(
            $updateNavigation->navigationSteps()->get()->toArray()
        );
    }

    public function test_save_sort_navigation()
    {
        $this->data['application_roles'] = [$this->applicationRole->id];
        $navigation = $this->service->createNavigation($this->data);

        $this->service->saveSortNavigation([
            [
                'id' => $navigation->id,
                'order' => 1,
            ]
        ]);

        $this->assertDatabaseHas('navigations', [
            'id' => $navigation->id,
            'order' => 1,
        ]);
    }
}
