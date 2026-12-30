<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Pay Connect for Laravel"></p>

# HiTechCloud Pay Connect for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

VietQR checkout and verified payment webhooks for Laravel shops.

Download: [PowerPoint](hitechcloud-payconnect-laravel-en.pptx) · [PDF](hitechcloud-payconnect-laravel-en.pdf)

## Less wiring, same client

| Before | With this project |
| --- | --- |
| Staff mark orders as paid after reading the bank statement | The webhook route marks the order when the signature is valid |
| Each webhook route repeats the signature check | The middleware rejects a wrong signature before your code runs |
| Nobody knows if the settings on the new server are right | hitechcloud:payconnect:ping checks configuration and connection |

## What the package adds to Laravel

<img src="images/features-en.png" alt="Order with VietQR; Find by your reference; Client from the container; One config file; Webhook middleware; Artisan commands">

## From Composer to the first call

<img src="images/flow-en.png" alt="Install → Configure → Call → Receive events">

## Packages and files involved

| Part | What it does |
| --- | --- |
| hitechcloud/payconnect-laravel | This package: provider, facade, config file and commands |
| hitechcloud/payconnect-sdk | PHP client with 7 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-payconnect.php | Published configuration, every value can come from .env |
| hitechcloud.payconnect.webhook | Route middleware that verifies webhook signatures |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Install and check

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/payconnect-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-payconnect-config

# .env
HITECHCLOUD_PAYCONNECT_KEY=...
HITECHCLOUD_PAYCONNECT_SECRET=...
HITECHCLOUD_PAYCONNECT_WEBHOOK_SECRET=...

php artisan hitechcloud:payconnect:ping
php artisan hitechcloud:payconnect:endpoints
```

## Keep in mind

- **Reconciliation software only.** Refunds and transfers are made in your bank, not through this API
- **Default plan.** 60 requests per minute per key, 1,000 orders per month and 2 receiving accounts
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-payconnect-laravel-en.pdf)
