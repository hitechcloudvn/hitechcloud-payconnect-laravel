<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Payconnect\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Payconnect\PayconnectClient.
 *
 * @property-read \HiTechCloud\Payconnect\Resources\OrdersResource $orders
 * @property-read \HiTechCloud\Payconnect\Resources\TransactionsResource $transactions
 * @property-read \HiTechCloud\Payconnect\Resources\BanksResource $banks
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Payconnect\PayconnectClient
 */
final class Payconnect extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-payconnect';
    }

    /** The underlying client, for resource access: Payconnect::client()->orders->... */
    public static function client(): \HiTechCloud\Payconnect\PayconnectClient
    {
        /** @var \HiTechCloud\Payconnect\PayconnectClient */
        return static::getFacadeRoot();
    }
}
