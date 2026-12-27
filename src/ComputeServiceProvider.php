<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Compute;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Compute\ComputeClient;
use HiTechCloud\Compute\HttpSender;

/** Registers the HiTechCloud Compute client, facade alias, commands. */
final class ComputeServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-compute';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-compute.php';
    }

    protected function clientClass(): string
    {
        return ComputeClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/compute-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new ComputeClient($options);
    }
}
