<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransSnapService
{
    public function createTransaction(array $parameters): object
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$clientKey = (string) config('services.midtrans.client_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$curlOptions[CURLOPT_CONNECTTIMEOUT] = 5;
        Config::$curlOptions[CURLOPT_TIMEOUT] = 20;

        return Snap::createTransaction($parameters);
    }
}
