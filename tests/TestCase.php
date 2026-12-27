<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Payconnect\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Payconnect\Facades\Payconnect;
use HiTechCloud\Laravel\Payconnect\PayconnectServiceProvider;
use HiTechCloud\Payconnect\HttpSender;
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
        $this->app->forgetInstance(\HiTechCloud\Payconnect\PayconnectClient::class);
        Payconnect::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, PayconnectServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudPayconnect' => Payconnect::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-payconnect.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-payconnect.key', 'test_key');
        $app['config']->set('hitechcloud-payconnect.secret', 'test_secret');
        $app['config']->set('hitechcloud-payconnect.webhook_secret', 'whsec_test');
        // The signing vector uses a fixed timestamp, so the age check is disabled in tests.
        $app['config']->set('hitechcloud-payconnect.webhook_tolerance', 0);
    }
}
