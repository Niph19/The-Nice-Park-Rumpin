<?php

use App\Services\DailyQuotaService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__, 2).'/vendor/autoload.php';

$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

[$script, $visitDate, $quantity, $readyFile, $holdMilliseconds] = $argv;

try {
    DB::transaction(function () use ($visitDate, $quantity, $readyFile, $holdMilliseconds): void {
        app(DailyQuotaService::class)->reserve($visitDate, (int) $quantity);

        if ($readyFile !== '-') {
            file_put_contents($readyFile, 'reserved');
        }

        usleep((int) $holdMilliseconds * 1000);
    });

    fwrite(STDOUT, "reserved\n");
} catch (ValidationException) {
    fwrite(STDOUT, "rejected\n");
}
