<?php

namespace Tests\Service;

use App\Models\Application;
use App\Models\User;
use App\Services\AccountManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountManagementServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\AccountManagementService
     */
    private $service;

    /**
     * @var \App\Models\User
     */
    private $user;

    /**
     * @var \App\Models\Application
     */
    private $application;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = AccountManagementService::create();
        $this->application = Application::factory()->create();
        $this->actingAs($this->user = User::factory()->create());

        $this->data = [
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'phone' => (int) $this->faker->phoneNumber,
        ];
    }

    public function test_get_accounts()
    {
        $this->service->createAccount($this->data);

        $accounts = $this->service->getAccounts();

        $this->assertNotEmpty($accounts);
    }

    public function test_get_accounts_with_pagination()
    {
        $this->service->createAccount($this->data);

        $accounts = $this->service->getAccounts(
            page: 1,
            limit: 10,
        );

        $this->assertNotEmpty($accounts);
        $this->assertTrue($accounts instanceof \Illuminate\Pagination\LengthAwarePaginator);
    }

    public function test_create_account()
    {
        Storage::fake('local');

        $this->data['profile'] = UploadedFile::fake()->image('logo.png');
        $createAccount = $this->service->createAccount($this->data);

        $this->assertDatabaseHas('users', [
            'name' => $this->data['name'],
            'email' => $this->data['email'],
            'profile_url' => $createAccount->profile_url,
        ]);
    }

    public function test_create_account_with_profile_s3()
    {
        config()->set('filesystems.default', 's3');
        Storage::fake('s3');

        $this->data['profile'] = UploadedFile::fake()->image('logo.png');
        $createAccount = $this->service->createAccount($this->data);

        $this->assertDatabaseHas('users', [
            'name' => $this->data['name'],
            'email' => $this->data['email'],
            'profile_url' => $createAccount->profile_url,
        ]);
    }

    public function test_get_account_by_id()
    {
        $account = $this->service->createAccount($this->data);

        $accountById = $this->service->getAccountById($account->id);

        $this->assertEquals($account->id, $accountById->id);
    }

    public function test_update_account()
    {
        config()->set('filesystems.default', 's3');
        Storage::fake('s3');
        $account = $this->service->createAccount($this->data);

        $this->data['name'] = $this->faker->name;
        $this->data['email'] = $this->faker->email;
        $this->data['profile'] = UploadedFile::fake()->image('logo.png');

        $updateAccount = $this->service->updateAccount($account->id, $this->data);

        $this->data['profile'] = UploadedFile::fake()->image('logo2.png');

        $updateAccount = $this->service->updateAccount($account->id, $this->data);

        $this->assertDatabaseHas('users', [
            'name' => $this->data['name'],
            'email' => $this->data['email'],
            'profile_url' => $updateAccount->profile_url,
        ]);
    }

    public function test_update_account_with_profile_s3()
    {
        Storage::fake('local');
        $account = $this->service->createAccount($this->data);

        $this->data['name'] = $this->faker->name;
        $this->data['email'] = $this->faker->email;
        $this->data['profile'] = UploadedFile::fake()->image('logo.png');

        $updateAccount = $this->service->updateAccount($account->id, $this->data);

        $this->data['profile'] = UploadedFile::fake()->image('logo2.png');

        $updateAccount = $this->service->updateAccount($account->id, $this->data);

        $this->assertDatabaseHas('users', [
            'name' => $this->data['name'],
            'email' => $this->data['email'],
            'profile_url' => $updateAccount->profile_url,
        ]);
    }

    public function test_delete_account()
    {
        $this->data['profile'] = UploadedFile::fake()->image('logo1.png');
        $account = $this->service->createAccount($this->data);

        $this->service->deleteAccount($account->id);

        $this->assertSoftDeleted('users', [
            'name' => $this->data['name'],
            'email' => $this->data['email'],
        ]);
    }

    // set_application_permission
    public function test_set_application_permission()
    {
        $this->service->setApplicationPermission($this->user->id, [$this->application->id]);

        $this->assertDatabaseHas(
            'application_permissions',
            [
                'user_id' => $this->user->id,
                'application_id' => $this->application->id,
            ]
        );
    }

    // set_application_permission
    public function test_cannot_set_application_permission_for_super_admin()
    {
        $this->expectException(\Exception::class);
        $this->user->role = User::ROLE_SUPERADMIN;
        $this->user->save();
        $this->service->setApplicationPermission($this->user->id, [$this->application->id]);
    }

    public function test_invite_user()
    {
        $email = 'foobar@gmail.com';

        $inviteUser = $this->service->inviteUser(
            name: $this->faker->name,
            email: $email,
            phone: (int) $this->faker->phoneNumber,
        );

        $this->assertNotEmpty($inviteUser['data']);
    }

    public function test_reinvite_user()
    {
        $email = 'foobar@gmail.com';

        $inviteUser = $this->service->inviteUser(
            name: $this->faker->name,
            email: $email,
            phone: (int) $this->faker->phoneNumber,
        );

        $this->assertNotEmpty($inviteUser['data']);
    }
}
