<?php

namespace Tests\Service;

use App\Services\AuthorizationService;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthorizationServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var array
     */
    private $data;

    /**
     * @var \App\Services\AuthorizationService
     */
    private $service;

    /**
     * @var \Illuminate\Http\Request
     */
    private $request;

    /**
     * @var \App\Models\Application
     */
    private $application;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new AuthorizationService();
        $this->application = \App\Models\Application::factory()->create();
        $this->request = new \Illuminate\Http\Request;
    }

    public function test_set_middleware_auth()
    {
        $mockRequest = \Symfony\Component\HttpFoundation\Request::create(
            uri: '/api/v1/navigations',
            method: 'GET',
            parameters: [],
            cookies: [],
            files: []
        );
        $mockRequest->headers->set('X-Application-Id', $this->application->application_id);
        $mockRequest->headers->set('Referer', $mockRequest->getSchemeAndHttpHost());
        // make token
        $payload = [];
        $payload['host'] = $mockRequest->getSchemeAndHttpHost();
        $payload['user'] = [
            'reference_code' => $this->faker->randomNumber(5),
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'role' => $this->faker->randomElement(['admin', 'user']),
            'role_name' => $this->faker->randomElement(['Super Admin', 'User']),
            'timezone' => 'Asia/Jakarta',
        ];
        $payload['client'] = [
            'code' => 'navigation',
            'name' => 'Navigation'
        ];
        $token = JWT::encode($payload, $this->application->application_secret, 'HS256');
        // set bearer token
        $mockRequest->headers->set('Authorization', 'Bearer ' . $token);
        $request = $this->request->createFromBase($mockRequest);

        $data = $this->service->authenticateRequest($request);
        $this->assertEquals([
            'status' => 200,
            'message' => 'Success',
        ], $data);
    }

    public function test_cannot_set_middleware_auth_if_application_not_found()
    {
        $mockRequest = \Symfony\Component\HttpFoundation\Request::create(
            uri: '/api/v1/navigations',
            method: 'GET',
            parameters: [],
            cookies: [],
            files: []
        );
        $mockRequest->headers->set('X-Application-Id', 6);
        $mockRequest->headers->set('Referer', $mockRequest->getSchemeAndHttpHost());
        // make token
        $payload = [];
        $payload['host'] = $mockRequest->getSchemeAndHttpHost();
        $payload['user'] = [
            'reference_code' => $this->faker->randomNumber(5),
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'role' => $this->faker->randomElement(['admin', 'user']),
            'role_name' => $this->faker->randomElement(['Super Admin', 'User']),
            'timezone' => 'Asia/Jakarta',
        ];
        $payload['client'] = [
            'code' => 'navigation',
            'name' => 'Navigation'
        ];
        $token = JWT::encode($payload, $this->application->application_secret, 'HS256');
        // set bearer token
        $mockRequest->headers->set('Authorization', 'Bearer ' . $token);
        $request = $this->request->createFromBase($mockRequest);

        $data = $this->service->authenticateRequest($request);

        $this->assertEquals([
            'status' => 401,
            'message' => 'API request are not allowed.',
        ], $data);
    }

    public function test_cannot_set_middleware_auth_if_origin_not_allowed()
    {
        $mockRequest = \Symfony\Component\HttpFoundation\Request::create(
            uri: '/api/v1/navigations',
            method: 'GET',
            parameters: [],
            cookies: [],
            files: []
        );
        $mockRequest->headers->set('X-Application-Id', $this->application->application_id);
        $mockRequest->headers->set('Referer', 'https://navigation.com');
        // make token
        $payload = [];
        $payload['host'] = $mockRequest->getSchemeAndHttpHost();
        $payload['user'] = [
            'reference_code' => $this->faker->randomNumber(5),
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'role' => $this->faker->randomElement(['admin', 'user']),
            'role_name' => $this->faker->randomElement(['Super Admin', 'User']),
            'timezone' => 'Asia/Jakarta',
        ];
        $payload['client'] = [
            'code' => 'navigation',
            'name' => 'Navigation'
        ];
        $token = JWT::encode($payload, $this->application->application_secret, 'HS256');
        // set bearer token
        $mockRequest->headers->set('Authorization', 'Bearer ' . $token);
        $request = $this->request->createFromBase($mockRequest);

        $data = $this->service->authenticateRequest($request);

        $this->assertEquals([
            'status' => 401,
            'message' => 'Request origin is not allowed.',
        ], $data);
    }

    public function test_cannot_set_middleware_auth_if_not_send_user_in_payload()
    {
        $mockRequest = \Symfony\Component\HttpFoundation\Request::create(
            uri: '/api/v1/navigations',
            method: 'GET',
            parameters: [],
            cookies: [],
            files: []
        );
        $mockRequest->headers->set('X-Application-Id', $this->application->application_id);
        $mockRequest->headers->set('Referer', $mockRequest->getSchemeAndHttpHost());
        // make token
        $payload = [];
        $payload['host'] = $mockRequest->getSchemeAndHttpHost();
        $payload['client'] = [
            'code' => 'navigation',
            'name' => 'Navigation'
        ];
        $token = JWT::encode($payload, $this->application->application_secret, 'HS256');
        // set bearer token
        $mockRequest->headers->set('Authorization', 'Bearer ' . $token);
        $request = $this->request->createFromBase($mockRequest);

        $data = $this->service->authenticateRequest($request);
        $this->assertEquals([
            'status' => 401,
            'message' => 'API request are not allowed.',
        ], $data);
    }


    public function test_cannot_set_middleware_auth_if_not_send_client_in_payload()
    {
        $mockRequest = \Symfony\Component\HttpFoundation\Request::create(
            uri: '/api/v1/navigations',
            method: 'GET',
            parameters: [],
            cookies: [],
            files: []
        );
        $mockRequest->headers->set('X-Application-Id', $this->application->application_id);
        $mockRequest->headers->set('Referer', $mockRequest->getSchemeAndHttpHost());
        // make token
        $payload = [];
        $payload['host'] = $mockRequest->getSchemeAndHttpHost();
        $payload['user'] = [
            'reference_code' => $this->faker->randomNumber(5),
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'role' => $this->faker->randomElement(['admin', 'user']),
            'role_name' => $this->faker->randomElement(['Super Admin', 'User']),
            'timezone' => 'Asia/Jakarta',
        ];
        $token = JWT::encode($payload, $this->application->application_secret, 'HS256');
        // set bearer token
        $mockRequest->headers->set('Authorization', 'Bearer ' . $token);
        $request = $this->request->createFromBase($mockRequest);

        $data = $this->service->authenticateRequest($request);
        $this->assertEquals([
            'status' => 401,
            'message' => 'API request are not allowed.',
        ], $data);
    }

    public function test_cannot_set_middleware_auth_if_user_payload_incompleted()
    {
        $mockRequest = \Symfony\Component\HttpFoundation\Request::create(
            uri: '/api/v1/navigations',
            method: 'GET',
            parameters: [],
            cookies: [],
            files: []
        );
        $mockRequest->headers->set('X-Application-Id', $this->application->application_id);
        $mockRequest->headers->set('Referer', $mockRequest->getSchemeAndHttpHost());
        // make token
        $payload = [];
        $payload['host'] = $mockRequest->getSchemeAndHttpHost();
        $payload['user'] = [
            'reference_code' => $this->faker->randomNumber(5),
            'name' => $this->faker->name,
            'timezone' => 'Asia/Jakarta',
            'role_name' => $this->faker->randomElement(['Super Admin', 'User']),
        ];
        $payload['client'] = [
            'code' => 'navigation',
            'name' => 'Navigation'
        ];
        $token = JWT::encode($payload, $this->application->application_secret, 'HS256');
        // set bearer token
        $mockRequest->headers->set('Authorization', 'Bearer ' . $token);
        $request = $this->request->createFromBase($mockRequest);

        $data = $this->service->authenticateRequest($request);
        $this->assertEquals([
            'status' => 401,
            'message' => 'API request are not allowed.',
        ], $data);
    }

    public function test_cannot_set_middleware_auth_if_client_payload_incompleted()
    {
        $mockRequest = \Symfony\Component\HttpFoundation\Request::create(
            uri: '/api/v1/navigations',
            method: 'GET',
            parameters: [],
            cookies: [],
            files: []
        );
        $mockRequest->headers->set('X-Application-Id', $this->application->application_id);
        $mockRequest->headers->set('Referer', $mockRequest->getSchemeAndHttpHost());
        // make token
        $payload = [];
        $payload['host'] = $mockRequest->getSchemeAndHttpHost();
        $payload['user'] = [
            'reference_code' => $this->faker->randomNumber(5),
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'role' => $this->faker->randomElement(['admin', 'user']),
            'role_name' => $this->faker->randomElement(['Super Admin', 'User']),
            'timezone' => 'Asia/Jakarta',
        ];
        $payload['client'] = [
            'code' => 'navigation',
        ];
        $token = JWT::encode($payload, $this->application->application_secret, 'HS256');
        // set bearer token
        $mockRequest->headers->set('Authorization', 'Bearer ' . $token);
        $request = $this->request->createFromBase($mockRequest);

        $data = $this->service->authenticateRequest($request);
        $this->assertEquals([
            'status' => 401,
            'message' => 'API request are not allowed.',
        ], $data);
    }
}
