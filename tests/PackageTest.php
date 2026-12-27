<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Compute\Tests;

use HiTechCloud\Laravel\Compute\Console\EndpointsCommand;
use HiTechCloud\Laravel\Compute\Facades\Compute;
use HiTechCloud\Compute\ComputeClient;
use HiTechCloud\Compute\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(ComputeClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-compute'));
        self::assertSame($client, Compute::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Compute::client()->services->service();
        self::assertSame('/v1/service', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Compute::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(71, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:compute:endpoints')
            ->expectsOutputToContain('/service')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:compute:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:compute:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/compute-laravel')->assertExitCode(0);
    }
}
