<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SchoolRequest;
use Illuminate\Support\Facades\DB;

class VisitorCancellationService
{
    public function cancelOrder(Order $order, int $userId): void
    {
        DB::transaction(function () use ($order, $userId): void {
            $order = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();
            abort_unless((int) $order->user_id === $userId, 404);

            if ($order->status === 'dibatalkan') {
                return;
            }

            abort_unless(
                $order->status === 'menunggu_pembayaran'
                    && ! $order->payments()->whereIn('status', ['pending', 'berhasil'])->exists(),
                409,
            );

            $this->releaseQuota($order);
            $order->update(['status' => 'dibatalkan', 'cancelled_at' => now()]);
            $order->statusLogs()->create([
                'status' => 'dibatalkan',
                'note' => 'Pesanan dibatalkan oleh pengunjung.',
            ]);

            if ($order->school_request_id !== null) {
                $schoolRequest = SchoolRequest::query()
                    ->whereKey($order->school_request_id)
                    ->lockForUpdate()
                    ->firstOrFail();
                abort_unless((int) $schoolRequest->user_id === $userId && $schoolRequest->status === 'disetujui', 409);

                $schoolRequest->update(['status' => 'dibatalkan']);
                $schoolRequest->logs()->create([
                    'changed_by' => $userId,
                    'status' => 'dibatalkan',
                    'note' => 'Permintaan dibatalkan oleh pemohon.',
                    'created_at' => now(),
                ]);
            }
        });
    }

    public function cancelSchoolRequest(SchoolRequest $schoolRequest, int $userId): void
    {
        $orderId = SchoolRequest::query()->whereKey($schoolRequest->getKey())->firstOrFail()->order()->value('id');

        if ($orderId !== null) {
            $this->cancelOrder(Order::query()->findOrFail($orderId), $userId);

            return;
        }

        DB::transaction(function () use ($schoolRequest, $userId): void {
            $schoolRequest = SchoolRequest::query()->whereKey($schoolRequest->getKey())->lockForUpdate()->firstOrFail();
            abort_unless((int) $schoolRequest->user_id === $userId, 404);

            if ($schoolRequest->status === 'dibatalkan') {
                return;
            }

            abort_unless(in_array($schoolRequest->status, ['diajukan', 'ditinjau', 'perlu_revisi'], true), 409);

            $schoolRequest->update(['status' => 'dibatalkan']);
            $schoolRequest->logs()->create([
                'changed_by' => $userId,
                'status' => 'dibatalkan',
                'note' => 'Permintaan dibatalkan oleh pemohon.',
                'created_at' => now(),
            ]);
        });
    }

    private function releaseQuota(Order $order): void
    {
        DB::table('daily_quotas')->where('id', $order->daily_quota_id)->lockForUpdate()->first();

        $released = DB::table('daily_quotas')
            ->where('id', $order->daily_quota_id)
            ->where('booked', '>=', $order->quantity)
            ->decrement('booked', $order->quantity);

        if ($released !== 1) {
            throw new \RuntimeException('Could not release the order quota safely.');
        }
    }
}
