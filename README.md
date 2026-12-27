# HiTechCloud Pay Connect for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Pay Connect PHP SDK](https://github.com/hitechcloudvn/hitechcloud-payconnect-sdk) (`hitechcloud/payconnect-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-payconnect-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-payconnect-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Usage

```php
use HiTechCloud\Payconnect\PayconnectClient;
use HiTechCloud\Laravel\Payconnect\Facades\Payconnect;

$result = Payconnect::client()->transactions->listTransactions();

// or inject the client
public function show(PayconnectClient $client) { return $client->transactions->listTransactions(); }
```

Errors are `HiTechCloud\Payconnect\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Webhooks

```php
Route::post('/webhooks/payconnect', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.payconnect.webhook');
```

Exclude the route from CSRF protection. Invalid signatures get `401 {"ok":false,"error":"invalid_signature"}`.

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
