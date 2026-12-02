<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\MidtransNotificationService;
use App\Services\MidtransSnapService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExpireUnpaidOrders extends Command
{
    protected $signature = 'orders:expire-unpaid';

    protected $description = 'Expire unpaid orders after checking their Midtrans status.';

    public function handle(MidtransSnapService $midtrans, MidtransNotificationService $notifications): int
    {
        Order::query()
            ->where('status', 'menunggu_pembayaran')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->chunkById(100, function ($orders) use ($midtrans, $notifications): void {
                foreach ($orders as $order) {
                    $payment = $order->payments()->latest('id')->first();

                    if (! $payment) {
                        $notifications->expireDueSchoolOrderWithoutPayment($order);

                        continue;
                    }

                    if ($payment->status === 'berhasil') {
                        continue;
                    }

                    if ($payment->status === 'kedaluwarsa') {
                        $notifications->expireDueOrder($payment);

                        continue;
                    }

                    try {
                        $status = $midtrans->transactionStatus($payment->midtrans_order_id);
                    } catch (Throwable $exception) {
                        if ($exception->getCode() === 404) {
                            $notifications->expireDueOrder($payment);

                            continue;
                        }

                        Log::warning('Midtrans status check skipped order expiry.', [
                            'payment_id' => $payment->getKey(),
                            'exception_type' => $exception::class,
                        ]);

                        continue;
                    }

                    if (! $notifications->applyVerifiedStatus($payment, $status)) {
                        Log::warning('Midtrans status did not match the stored payment; order expiry was skipped.', [
                            'payment_id' => $payment->getKey(),
                        ]);
                    }
                }
            });

        return self::SUCCESS;
    }
}
