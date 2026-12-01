<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

test('concurrent reservations cannot oversell the last available quota', function () {
    if (DB::connection()->getDriverName() !== 'mysql') {
        $this->markTestSkipped('This integration test requires a dedicated MySQL test database.');
    }

    $visitDate = today()->addDays(1)->toDateString();
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => $visitDate,
        'quota' => 10,
        'booked' => 0,
        'is_closed' => false,
    ]);
    $readyFile = sys_get_temp_dir().DIRECTORY_SEPARATOR.'quota-reserved-'.Str::uuid();

    $connection = config('database.connections.mysql');
    $workerEnvironment = [
        'APP_ENV' => 'testing',
        'DB_CONNECTION' => 'mysql',
        'DB_HOST' => (string) $connection['host'],
        'DB_PORT' => (string) $connection['port'],
        'DB_DATABASE' => (string) $connection['database'],
        'DB_USERNAME' => (string) $connection['username'],
        'DB_PASSWORD' => (string) ($connection['password'] ?? ''),
        'DB_URL' => '',
    ];

    if ($connection['unix_socket'] ?? null) {
        $workerEnvironment['DB_SOCKET'] = (string) $connection['unix_socket'];
    }

    $worker = base_path('tests/Support/daily-quota-reservation-worker.php');
    $first = new Process([PHP_BINARY, $worker, $visitDate, '7', $readyFile, '750'], base_path(), $workerEnvironment);
    $second = new Process([PHP_BINARY, $worker, $visitDate, '7', '-', '0'], base_path(), $workerEnvironment);
    $first->setTimeout(15);
    $second->setTimeout(15);

    try {
        $first->start();
        $deadline = microtime(true) + 10;

        while (! file_exists($readyFile) && $first->isRunning() && microtime(true) < $deadline) {
            usleep(10_000);
        }

        expect(file_exists($readyFile))->toBeTrue($first->getErrorOutput().$first->getOutput());

        $second->start();
        $first->wait();
        $second->wait();

        expect($first->isSuccessful())->toBeTrue($first->getErrorOutput().$first->getOutput())
            ->and(trim($first->getOutput()))->toBe('reserved')
            ->and($second->isSuccessful())->toBeTrue($second->getErrorOutput().$second->getOutput())
            ->and(trim($second->getOutput()))->toBe('rejected')
            ->and((int) DB::table('daily_quotas')->where('id', $quotaId)->value('booked'))->toBe(7);
    } finally {
        if ($first->isRunning()) {
            $first->stop(0);
        }

        if ($second->isRunning()) {
            $second->stop(0);
        }

        @unlink($readyFile);
        DB::table('daily_quotas')->where('id', $quotaId)->delete();
    }
});
