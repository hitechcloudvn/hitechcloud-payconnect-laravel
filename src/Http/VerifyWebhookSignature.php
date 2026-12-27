<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Payconnect\Http;

use HiTechCloud\Laravel\Core\ConfigRepository;
use HiTechCloud\Laravel\Core\Http\WebhookMiddleware;
use HiTechCloud\Payconnect\Webhook;

/**
 * Verifies HiTechCloud Pay Connect webhook signatures (alias `hitechcloud.payconnect.webhook`).
 * The decoded event is available as $request->attributes->get('hitechcloud_webhook').
 */
final class VerifyWebhookSignature extends WebhookMiddleware
{
    protected function secret(): ?string
    {
        return ConfigRepository::string((array) config('hitechcloud-payconnect'), 'webhook_secret');
    }

    protected function verify(string $payload, array $headers, string $secret): mixed
    {
        $tolerance = config('hitechcloud-payconnect.webhook_tolerance');

        return Webhook::verify($payload, self::flattenHeaders($headers), $secret, $tolerance === null ? null : (int) $tolerance);
    }
}
