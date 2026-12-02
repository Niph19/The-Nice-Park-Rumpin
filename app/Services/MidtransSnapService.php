<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransSnapService
{
    public function createTransaction(array $parameters): object
    {
        $this->configure();

        return Snap::createTransaction($parameters);
    }

    public function transactionStatus(string $midtransOrderId): object
    {
        $this->configure();

        return Transaction::status($midtransOrderId);
    }

    private function configure(): void
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$clientKey = (string) config('services.midtrans.client_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$curlOptions[CURLOPT_CONNECTTIMEOUT] = 5;
        Config::$curlOptions[CURLOPT_TIMEOUT] = 20;
        // SDK 2.6.2 requires a non-empty header option when merging custom cURL options.
        Config::$curlOptions[CURLOPT_HTTPHEADER] = ['Expect:'];
    }
}
