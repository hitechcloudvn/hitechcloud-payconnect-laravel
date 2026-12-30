<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Pay Connect for Laravel: VietQR checkout and verified payment webhooks for Laravel shops"></p>

# HiTechCloud Pay Connect for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Pay Connect. It registers the PHP client `hitechcloud/payconnect-sdk` in the container and adds a config file, a facade, webhook middleware and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-payconnect-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-payconnect-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the package adds to Laravel: Order with VietQR; Find by your reference; Client from the container; One config file; Webhook middleware; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Receive events"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-payconnect-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-payconnect-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/payconnect-laravel)](https://packagist.org/packages/hitechcloud/payconnect-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/payconnect-sdk`](https://github.com/hitechcloudvn/hitechcloud-payconnect-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/payconnect-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/payconnect-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-payconnect-config
```

The service provider and the `HiTechCloudPayconnect` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_PAYCONNECT_URL` | API base URL (default `https://payconnect-api.hitechcloud.vn/v1`) |
| `HITECHCLOUD_PAYCONNECT_KEY` | API key |
| `HITECHCLOUD_PAYCONNECT_SECRET` | API secret (request signing) |
| `HITECHCLOUD_PAYCONNECT_WEBHOOK_SECRET` | Webhook signing secret |
| `HITECHCLOUD_PAYCONNECT_WEBHOOK_TOLERANCE` | Maximum webhook age in seconds (default 300) |
| `HITECHCLOUD_PAYCONNECT_TIMEOUT`, `HITECHCLOUD_PAYCONNECT_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-payconnect.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Payconnect\PayconnectClient;
use HiTechCloud\Laravel\Payconnect\Facades\Payconnect;

$result = Payconnect::client()->transactions->listTransactions();

// or inject the client
public function show(PayconnectClient $client) { return $client->transactions->listTransactions(); }
```

Errors are `HiTechCloud\Payconnect\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `orders` | 5 | Create a pending order with its VietQR; Find an order by your order_ref; Order details; Order details plus the VietQR image as qr_png_base64 |
| `transactions` | 1 | Reconciled bank transactions |
| `banks` | 1 | Supported banks |

Each group is a property of the client, for example `Payconnect::client()->orders`. `php artisan hitechcloud:payconnect:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-payconnect-sdk#readme).

## Webhooks

```php
Route::post('/webhooks/payconnect', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.payconnect.webhook');
```

Exclude the route from CSRF protection. Invalid signatures get `401 {"ok":false,"error":"invalid_signature"}`.

Events: `order.paid`, `order.partial`, `order.overpaid`, `transaction.review`, `ping`.

## Artisan

```bash
php artisan hitechcloud:payconnect:ping        # check configuration and connectivity
php artisan hitechcloud:payconnect:endpoints   # list the 7 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Payconnect\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
