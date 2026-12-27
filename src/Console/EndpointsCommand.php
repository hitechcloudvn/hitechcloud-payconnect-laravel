<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Payconnect\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Pay Connect endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['POST', '/orders', 'orders->createOrder()', ''],
        ['GET', '/orders', 'orders->getOrderByRef()', ''],
        ['GET', '/orders/{id}', 'orders->getOrder()', ''],
        ['GET', '/orders/{id}/qr', 'orders->getOrderQr()', ''],
        ['POST', '/orders/{id}/cancel', 'orders->cancelOrder()', ''],
        ['GET', '/transactions', 'transactions->listTransactions()', ''],
        ['GET', '/banks', 'banks->listBanks()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:payconnect:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Pay Connect API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudPayconnect::client()->...');

        return self::SUCCESS;
    }
}
