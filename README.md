<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Compute for Laravel: Control HiTechCloud servers from Laravel controllers, queued jobs and the scheduler"></p>

# HiTechCloud Compute for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Compute. It registers the PHP client `hitechcloud/compute-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus a my.hitechcloud.vn token.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-compute-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-compute-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What you get after composer require: Power actions; VM lifecycle; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-compute-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-compute-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/compute-laravel)](https://packagist.org/packages/hitechcloud/compute-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/compute-sdk`](https://github.com/hitechcloudvn/hitechcloud-compute-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/compute-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/compute-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-compute-config
```

The service provider and the `HiTechCloudCompute` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_API_URL` | API base URL (default `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | API key |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Set `HITECHCLOUD_API_URL=ote` to use the OTE sandbox: reads return your real data, writes are simulated.

Other keys in `config/hitechcloud-compute.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Compute\ComputeClient;
use HiTechCloud\Laravel\Compute\Facades\Compute;

$result = Compute::client()->services->service();

// or inject the client
public function show(ComputeClient $client) { return $client->services->service(); }
```

Errors are `HiTechCloud\Compute\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `services` | 9 | List services; Service details; List service methods; Cancel Service |
| `cloudVirtualMachine` | 20 | Upgrade Options; Upgrade Request; List VMs; Create VM |
| `virtualizorServices` | 5 | Suspend VM; Unsuspend VM; Reset VM password; List Rebuild templates |
| `cloudService` | 11 | Shutdown VM; Reset VM; List IPs; List IP Pools |
| `fibaCloud` | 3 | Machine Status; Power Action; OS Templates |
| `vCloudStackPublicCloud` | 4 | Rescue VM; Unrescue VM; Console VM; Get VM usage |
| `locationV2` | 4 | Countries List; Get State; Get City; Get City by State Name |
| `openClawManagement` | 2 | Service Status; Restart Service |
| `hiTechCloudProxmox` | 10 | Machine status; Power action; List machines; List addresses |
| `hiTechCloudVirtualizor` | 3 | Machine Status; Power Action; Bandwidth Usage |

Each group is a property of the client, for example `Compute::client()->services`. `php artisan hitechcloud:compute:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-compute-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:compute:ping        # check configuration and connectivity
php artisan hitechcloud:compute:endpoints   # list the 71 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Compute\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
