<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Payconnect;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Payconnect\PayconnectClient;
use HiTechCloud\Payconnect\HttpSender;

/** Registers the HiTechCloud Pay Connect client, facade alias, commands and webhook middleware. */
final class PayconnectServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-payconnect';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-payconnect.php';
    }

    protected function clientClass(): string
    {
        return PayconnectClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/payconnect-laravel';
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

        return new PayconnectClient($options);
    }

    public function boot(): void
    {
        parent::boot();
        $this->app->make('router')->aliasMiddleware('hitechcloud.payconnect.webhook', Http\VerifyWebhookSignature::class);
    }
}
