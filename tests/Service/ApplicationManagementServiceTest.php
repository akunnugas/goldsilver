<?php

namespace Tests\Service;

use App\Models\Module;
use App\Models\User;
use App\Services\ApplicationManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\ApplicationManagementService
     */
    private $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = ApplicationManagementService::create();

        // Make super admin.
        User::factory()->count(5)->create([
            'role' => User::ROLE_SUPERADMIN,
        ]);

        $this->data = [
            'name' => $this->faker->name,
        ];
    }

    public function test_get_applications()
    {
        $this->service->createApplication($this->data);

        $applications = $this->service->getApplications();

        $this->assertNotEmpty($applications);
    }

    public function test_get_applications_with_pagination()
    {
        $this->service->createApplication($this->data);

        $applications = $this->service->getApplications(
            page: 1,
            limit: 10,
        );

        $this->assertNotEmpty($applications);
        $this->assertTrue($applications instanceof \Illuminate\Pagination\LengthAwarePaginator);
    }

    public function test_create_application()
    {
        Storage::fake('local');

        $this->data['logo'] = UploadedFile::fake()->image('logo.png');
        $createApplication = $this->service->createApplication($this->data);

        $this->data['logo_url'] = $createApplication->logo_url;
        unset($this->data['logo']);

        $this->assertDatabaseHas('applications', $this->data);
    }

    public function test_create_application_with_logo_s3()
    {
        config()->set('filesystems.default', 's3');
        Storage::fake('s3');

        $this->data['logo'] = UploadedFile::fake()->image('logo.png');
        $createApplication = $this->service->createApplication($this->data);

        $this->data['logo_url'] = $createApplication->logo_url;
        unset($this->data['logo']);

        $this->assertDatabaseHas('applications', $this->data);
    }

    public function test_get_application_by_id()
    {
        $application = $this->service->createApplication($this->data);

        $applicationById = $this->service->getApplicationById($application->id);

        $this->assertEquals($application->id, $applicationById->id);
    }

    public function test_update_application()
    {
        Storage::fake('local');

        $this->data['logo'] = UploadedFile::fake()->image('logo1.png');
        $application = $this->service->createApplication($this->data);

        $this->data['logo'] = UploadedFile::fake()->image('logo2.png');
        $updateApplication = $this->service->updateApplication($application->id, [
            'name' => 'Updated Name',
            'logo' => $this->data['logo'],
        ]);

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'name' => 'Updated Name',
            'logo_url' => $updateApplication->logo_url,
        ]);
    }

    public function test_update_application_with_s3()
    {
        config()->set('filesystems.default', 's3');
        Storage::fake('s3');

        $this->data['logo'] = UploadedFile::fake()->image('logo1.png');
        $application = $this->service->createApplication($this->data);

        $this->data['logo'] = UploadedFile::fake()->image('logo2.png');
        $updateApplication = $this->service->updateApplication($application->id, [
            'name' => 'Updated Name',
            'logo' => $this->data['logo'],
        ]);

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'name' => 'Updated Name',
            'logo_url' => $updateApplication->logo_url,
        ]);
    }

    public function test_delete_application()
    {
        $application = $this->service->createApplication($this->data);

        $this->data['logo'] = UploadedFile::fake()->image('logo1.png');
        $this->service->deleteApplication($application->id);

        $this->assertSoftDeleted('applications', [
            'id' => $application->id,
        ]);
    }

    public function test_cannot_delete_application_if_reference_by_module()
    {
        $this->expectException(\Exception::class);

        $application = $this->service->createApplication($this->data);

        Module::factory()->count(5)->create([
            'application_id' => $application->id,
        ]);

        $this->service->deleteApplication($application->id);
    }
}
