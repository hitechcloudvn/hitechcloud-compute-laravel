<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Compute\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Compute\Facades\Compute;
use HiTechCloud\Laravel\Compute\ComputeServiceProvider;
use HiTechCloud\Compute\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Compute\ComputeClient::class);
        Compute::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, ComputeServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudCompute' => Compute::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-compute.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-compute.key', 'test_key');
    }
}
