<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\SchoolRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SchoolRequestReviewService
{
    public function review(
        SchoolRequest $schoolRequest,
        int $reviewerId,
        string $status,
        ?string $note,
        DailyQuotaService $quotas,
        GeneralTicketPriceCalculator $prices,
    ): ?Order {
        return DB::transaction(function () use ($schoolRequest, $reviewerId, $status, $note, $quotas, $prices): ?Order {
            $schoolRequest = SchoolRequest::query()->whereKey($schoolRequest->getKey())->lockForUpdate()->firstOrFail();

            abort_unless(in_array($schoolRequest->status, ['diajukan', 'ditinjau'], true), 409);

            if ($status === 'ditinjau') {
                abort_unless($schoolRequest->status === 'diajukan', 409);
            } else {
                abort_unless($schoolRequest->status === 'ditinjau', 409);
            }

            if ($status === 'disetujui') {
                return $this->approve($schoolRequest, $reviewerId, $note, $quotas, $prices);
            }

            $schoolRequest->update(['status' => $status]);
            $schoolRequest->logs()->create([
                'changed_by' => $reviewerId,
                'status' => $status,
                'note' => $note,
                'created_at' => now(),
            ]);

            return null;
        });
    }

    private function approve(
        SchoolRequest $schoolRequest,
        int $reviewerId,
        ?string $note,
        DailyQuotaService $quotas,
        GeneralTicketPriceCalculator $prices,
    ): Order {
        abort_if($schoolRequest->order()->exists(), 409);

        $product = Product::query()->whereKey($schoolRequest->product_id)->sharedLock()->first();

        if (! $product || ! $product->is_active || $product->category !== 'paket_sekolah') {
            throw ValidationException::withMessages(['product_id' => 'Paket sekolah ini tidak tersedia.']);
        }

        $quantity = (int) $schoolRequest->participant_count;
        $minimum = (int) ($product->min_quantity ?? 1);

        if ($quantity < $minimum) {
            throw ValidationException::withMessages([
                'participant_count' => "Jumlah minimum peserta paket sekolah adalah {$minimum}.",
            ]);
        }

        $visitDate = $schoolRequest->visit_date->toDateString();
        $quota = $quotas->reserve($visitDate, $quantity);
        $unitPrice = $prices->unitPrice($product, $visitDate);
        $approvedAt = now();
        $order = Order::query()->create([
            'booking_code' => 'TNP-'.Str::upper((string) Str::ulid()),
            'user_id' => $schoolRequest->user_id,
            'product_id' => $product->getKey(),
            'daily_quota_id' => $quota->getKey(),
            'school_request_id' => $schoolRequest->getKey(),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_amount' => $prices->total($unitPrice, $quantity),
            'status' => 'menunggu_pembayaran',
            'expires_at' => $approvedAt->copy()->addHours(24),
            'created_at' => $approvedAt,
            'updated_at' => $approvedAt,
        ]);
        $order->statusLogs()->create(['status' => $order->status]);

        $schoolRequest->update(['status' => 'disetujui']);
        $schoolRequest->logs()->create([
            'changed_by' => $reviewerId,
            'status' => 'disetujui',
            'note' => $note,
            'created_at' => now(),
        ]);

        return $order;
    }
}
