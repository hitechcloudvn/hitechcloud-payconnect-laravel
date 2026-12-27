<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Payconnect\Console;

use Illuminate\Console\Command;
use HiTechCloud\Payconnect\PayconnectClient;
use HiTechCloud\Payconnect\Exception\ApiError;

/** Checks connectivity and credentials by calling listTransactions (GET /transactions). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:payconnect:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Pay Connect';

    public function handle(PayconnectClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->transactions->listTransactions();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /transactions');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
