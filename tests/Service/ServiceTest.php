<?php

namespace Tests\Service;

use App\Services\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @var \App\Services\Service
     */
    private $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = Service::create();
    }

    // test if the service is created and instance of Service static class
    public function test_create_service()
    {
        $this->assertInstanceOf(Service::class, $this->service);
    }
}
