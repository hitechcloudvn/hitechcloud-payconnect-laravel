<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Payconnect\Tests;

use HiTechCloud\Laravel\Payconnect\Console\EndpointsCommand;
use HiTechCloud\Laravel\Payconnect\Facades\Payconnect;
use HiTechCloud\Payconnect\PayconnectClient;
use HiTechCloud\Payconnect\Exception\NotFoundError;
use HiTechCloud\Laravel\Core\Http\WebhookMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(PayconnectClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-payconnect'));
        self::assertSame($client, Payconnect::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Payconnect::client()->transactions->listTransactions();
        self::assertSame('/v1/transactions', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('test_key', $this->sender->calls[0]['headers']['X-PayConnect-Key']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Payconnect::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(7, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:payconnect:endpoints')
            ->expectsOutputToContain('/orders')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:payconnect:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:payconnect:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/payconnect-laravel')->assertExitCode(0);
    }

    /** @return array<string, string> server variables carrying the signed headers */
    private static function signedServer(): array
    {
        return [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_PAYCONNECT_SIGNATURE' => '8f2c852a755818ab27fe07344539bc3caa56f10330082c41d7c9dc5d2ec092bb',
            'HTTP_X_PAYCONNECT_TIMESTAMP' => '1700000000',
        ];
    }

    private function webhookRoute(): void
    {
        Route::post('/webhooks/payconnect', static fn (Request $request) => response()->json([
            'event' => $request->attributes->get(WebhookMiddleware::ATTRIBUTE),
        ]))->middleware('hitechcloud.payconnect.webhook');
    }

    public function testWebhookMiddlewareAcceptsSignedDelivery(): void
    {
        $this->webhookRoute();
        $body = '{"event":"test.event","data":{"id":1}}';
        $this->call('POST', '/webhooks/payconnect', [], [], [], self::signedServer(), $body)
            ->assertOk()
            ->assertJson(['event' => json_decode($body, true)]);
    }

    public function testWebhookMiddlewareRejectsTamperedDelivery(): void
    {
        $this->webhookRoute();
        $body = str_replace('1', '2', '{"event":"test.event","data":{"id":1}}');
        $this->call('POST', '/webhooks/payconnect', [], [], [], self::signedServer(), $body)
            ->assertStatus(401)
            ->assertJson(['ok' => false, 'error' => 'invalid_signature']);
    }
}
