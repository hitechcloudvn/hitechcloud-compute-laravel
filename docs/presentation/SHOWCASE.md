<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Compute for Laravel"></p>

# HiTechCloud Compute for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Control HiTechCloud servers from Laravel controllers, queued jobs and the scheduler.

Download: [PowerPoint](hitechcloud-compute-laravel-en.pptx) · [PDF](hitechcloud-compute-laravel-en.pdf)

## One place for the API client

| Before | With this project |
| --- | --- |
| A nightly restart lives in a separate shell script | A scheduled Laravel job calls the same client as the rest of the app |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |

## What you get after composer require

<img src="images/features-en.png" alt="Power actions; VM lifecycle; Client from the container; One config file; Typed exceptions; Artisan commands">

## How the package fits in

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## The pieces and their jobs

| Part | What it does |
| --- | --- |
| hitechcloud/compute-laravel | This package: provider, facade, config file and commands |
| hitechcloud/compute-sdk | PHP client with 71 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-compute.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Get it running

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/compute-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-compute-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:compute:ping
php artisan hitechcloud:compute:endpoints
```

## Limits to plan for

- **Methods depend on the platform.** Call serviceMethods first: not every service supports every action
- **Destroy and rebuild are final.** Methods marked as dangerous erase data or cost money in production
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-compute-laravel-en.pdf)
