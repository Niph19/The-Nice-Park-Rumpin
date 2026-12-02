<?php

namespace App\Services;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Models\SchoolRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class MidtransNotificationService
{
    private const LOGGED_FIELDS = [
        'order_id',
        'transaction_id',
        'transaction_status',
        'status_code',
        'gross_amount',
        'currency',
        'payment_type',
        'fraud_status',
        'transaction_time',
        'settlement_time',
        'expiry_time',
    ];

    public function process(array $payload, MidtransSnapService $midtrans): bool
    {
        $orderId = $this->stringValue($payload['order_id'] ?? null);
        $signatureValid = $this->hasValidSignature($payload);

        if ($orderId === null || strlen($orderId) > 255) {
            return true;
        }

        if (! $signatureValid) {
            return true;
        }

        $payment = Payment::query()->where('midtrans_order_id', $orderId)->first();

        if (! $payment) {
            $this->logNotification($orderId, true, $payload);

            return true;
        }

        try {
            $verified = $midtrans->transactionStatus($orderId);
        } catch (Throwable $exception) {
            Log::warning('Midtrans transaction status verification failed.', [
                'payment_id' => $payment->getKey(),
                'exception_type' => $exception::class,
                'exception_code' => $exception->getCode(),
            ]);

            return false;
        }

        if (! $this->matchesProviderTransaction($verified, $payload, $payment)) {
            return true;
        }

        $verifiedPayload = (array) $verified;
        $verifiedStatus = $this->stringValue($verifiedPayload['transaction_status'] ?? null);
        $loggedPayload = array_intersect_key($payload, array_flip(self::LOGGED_FIELDS));

        DB::transaction(function () use ($orderId, $verifiedPayload, $verifiedStatus, $loggedPayload): void {
            $payment = Payment::query()
                ->where('midtrans_order_id', $orderId)
                ->lockForUpdate()
                ->first();

            $inserted = PaymentWebhookLog::query()->insertOrIgnore([
                'payment_id' => $payment?->id,
                'midtrans_order_id' => $orderId,
                'midtrans_transaction_id' => $this->stringValue($verifiedPayload['transaction_id'] ?? null),
                'transaction_status' => $verifiedStatus,
                'payload' => json_encode($loggedPayload, JSON_THROW_ON_ERROR),
                'signature_valid' => true,
                'received_at' => now(),
            ]);

            if ($inserted !== 1 || ! $payment) {
                return;
            }

            $this->applyVerifiedStatus($payment, (object) $verifiedPayload, true);
        });

        return true;
    }

    public function applyVerifiedStatus(
        Payment $payment,
        object $verified,
        bool $locked = false,
        string $verificationType = 'otomatis',
        ?int $verifiedBy = null,
    ): bool {
        $apply = function () use ($payment, $verified, $verificationType, $verifiedBy): bool {
            $payment = Payment::query()->whereKey($payment->getKey())->lockForUpdate()->first();
            $data = (array) $verified;

            if (! $payment
                || $this->stringValue($data['order_id'] ?? null) !== $payment->midtrans_order_id
                || blank($this->stringValue($data['transaction_id'] ?? null))) {
                return false;
            }

            $order = Order::query()->whereKey($payment->order_id)->lockForUpdate()->first();

            if (! $order || ! $this->matchesStoredTransaction($data, $payment, $order)) {
                return false;
            }

            $status = $this->verifiedStatus($data);

            if ($status === null || ($payment->status === 'berhasil' && $status !== 'berhasil')) {
                return false;
            }

            if ($status === 'pending' && $payment->status !== 'pending') {
                return false;
            }

            if ($status === 'berhasil'
                && $order->status === 'menunggu_pembayaran'
                && $order->expires_at?->isPast()
                && $this->transactionPaidAt($data)->gt($order->expires_at)) {
                $this->expireOrder($order, $payment);
            }

            $payment->forceFill([
                'payment_method' => $this->stringValue($data['payment_type'] ?? null) ?? $payment->payment_method,
                'status' => $status,
                'verification_type' => $verificationType,
                'verified_by' => $verifiedBy,
                'verified_at' => now(),
                'paid_at' => $status === 'berhasil'
                    ? $this->transactionPaidAt($data)
                    : $payment->paid_at,
            ])->save();

            if ($status === 'berhasil' && in_array($order->status, ['menunggu_pembayaran', 'dibayar'], true)) {
                if ($order->status === 'menunggu_pembayaran') {
                    $order->update(['status' => 'dibayar']);
                    $order->statusLogs()->create([
                        'status' => 'dibayar',
                        'note' => 'Pembayaran Midtrans terverifikasi.',
                    ]);
                }

                ETicket::query()->firstOrCreate(
                    ['order_id' => $order->getKey()],
                    [
                        'qr_token' => Str::random(64),
                        'status' => 'belum_dipakai',
                        'issued_at' => now(),
                    ],
                );
            } elseif ($status === 'kedaluwarsa') {
                if ($order->school_request_id === null || $order->expires_at?->isPast()) {
                    $this->expireOrder($order, $payment);
                }
            } elseif ($status === 'pending' && $order->status === 'menunggu_pembayaran') {
                $expiry = $this->stringValue($data['expiry_time'] ?? null);

                if ($expiry !== null && $order->school_request_id === null) {
                    $order->update(['expires_at' => Carbon::parse($expiry, 'Asia/Jakarta')->utc()]);
                }
            } elseif ($status !== 'berhasil' && $order->status === 'menunggu_pembayaran' && $order->expires_at?->isPast()) {
                $this->expireOrder($order, $payment);
            }

            return true;
        };

        return $locked ? $apply() : DB::transaction($apply);
    }

    public function expireDueOrder(Payment $payment): bool
    {
        return DB::transaction(function () use ($payment): bool {
            $payment = Payment::query()->whereKey($payment->getKey())->lockForUpdate()->first();

            if (! $payment || ! in_array($payment->status, ['pending', 'gagal', 'kedaluwarsa'], true)) {
                return false;
            }

            $order = Order::query()->whereKey($payment->order_id)->lockForUpdate()->first();

            if (! $order || $order->status !== 'menunggu_pembayaran' || ! $order->expires_at || $order->expires_at->gt(now())) {
                return false;
            }

            if ($payment->status === 'pending') {
                $payment->forceFill([
                    'status' => 'kedaluwarsa',
                    'verification_type' => 'otomatis',
                    'verified_at' => now(),
                ])->save();
            }
            $this->expireOrder($order, $payment);

            return true;
        });
    }

    public function expireDueSchoolOrderWithoutPayment(Order $candidate): bool
    {
        return DB::transaction(function () use ($candidate): bool {
            $order = Order::query()->whereKey($candidate->getKey())->lockForUpdate()->first();

            if (! $order
                || $order->school_request_id === null
                || $order->status !== 'menunggu_pembayaran'
                || ! $order->expires_at
                || $order->expires_at->isFuture()
                || $order->payments()->exists()) {
                return false;
            }

            $schoolRequest = SchoolRequest::query()
                ->whereKey($order->school_request_id)
                ->lockForUpdate()
                ->first();

            if (! $schoolRequest || $schoolRequest->status !== 'disetujui') {
                return false;
            }

            $this->expireOrder($order, null);

            return true;
        });
    }

    private function expireOrder(Order $order, ?Payment $payment): void
    {
        if ($order->status !== 'menunggu_pembayaran' || $payment?->status === 'berhasil') {
            return;
        }

        DB::table('daily_quotas')->where('id', $order->daily_quota_id)->lockForUpdate()->first();

        $released = DB::table('daily_quotas')
            ->where('id', $order->daily_quota_id)
            ->where('booked', '>=', $order->quantity)
            ->decrement('booked', $order->quantity);

        if ($released !== 1) {
            throw new \RuntimeException('Could not release the order quota safely.');
        }

        $order->update(['status' => 'kedaluwarsa']);
        $order->statusLogs()->create([
            'status' => 'kedaluwarsa',
            'note' => 'Batas waktu pembayaran terlewati; kuota dikembalikan.',
        ]);

        if ($order->school_request_id !== null) {
            $schoolRequest = SchoolRequest::query()
                ->whereKey($order->school_request_id)
                ->lockForUpdate()
                ->first();

            if ($schoolRequest?->status === 'disetujui') {
                $schoolRequest->update(['status' => 'kedaluwarsa']);
                $schoolRequest->logs()->create([
                    'changed_by' => null,
                    'status' => 'kedaluwarsa',
                    'note' => 'Batas waktu 24 jam sejak persetujuan terlewati.',
                    'created_at' => now(),
                ]);
            }
        }
    }

    private function logNotification(string $orderId, bool $signatureValid, array $payload): void
    {
        PaymentWebhookLog::query()->insertOrIgnore([
            'payment_id' => Payment::query()->where('midtrans_order_id', $orderId)->value('id'),
            'midtrans_order_id' => $orderId,
            'midtrans_transaction_id' => null,
            'transaction_status' => null,
            'payload' => json_encode(array_intersect_key($payload, array_flip(self::LOGGED_FIELDS)), JSON_THROW_ON_ERROR),
            'signature_valid' => $signatureValid,
            'received_at' => now(),
        ]);
    }

    private function matchesProviderTransaction(object $verified, array $notification, Payment $payment): bool
    {
        $data = (array) $verified;

        return $this->stringValue($data['order_id'] ?? null) === $payment->midtrans_order_id
            && $this->stringValue($data['transaction_id'] ?? null) === $this->stringValue($notification['transaction_id'] ?? null)
            && $this->minorUnits($data['gross_amount'] ?? null) === $this->minorUnits((string) $payment->gross_amount)
            && $this->minorUnits($notification['gross_amount'] ?? null) === $this->minorUnits((string) $payment->gross_amount)
            && ($this->stringValue($data['currency'] ?? null) ?? 'IDR') === 'IDR';
    }

    private function hasValidSignature(array $payload): bool
    {
        $secret = config('services.midtrans.signature_secret_key');
        $orderId = $this->stringValue($payload['order_id'] ?? null);
        $statusCode = $this->stringValue($payload['status_code'] ?? null);
        $grossAmount = $this->stringValue($payload['gross_amount'] ?? null);
        $signature = $this->stringValue($payload['signature_key'] ?? null);

        if (blank($secret) || $orderId === null || $statusCode === null || $grossAmount === null || $signature === null) {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$secret);

        return hash_equals($expected, $signature);
    }

    private function matchesStoredTransaction(array $payload, Payment $payment, Order $order): bool
    {
        $grossAmount = $this->minorUnits($payload['gross_amount'] ?? null);
        $paymentAmount = $this->minorUnits((string) $payment->gross_amount);
        $orderAmount = $this->minorUnits((string) $order->total_amount);
        $currency = $this->stringValue($payload['currency'] ?? null);

        return $grossAmount !== null
            && $grossAmount === $paymentAmount
            && $grossAmount === $orderAmount
            && $currency === 'IDR';
    }

    private function verifiedStatus(array $payload): ?string
    {
        $status = strtolower($this->stringValue($payload['transaction_status'] ?? null) ?? '');
        $statusCode = $this->stringValue($payload['status_code'] ?? null);
        $fraudStatus = strtolower($this->stringValue($payload['fraud_status'] ?? null) ?? '');

        return match ($status) {
            'settlement' => $statusCode === '200' && ($fraudStatus === '' || $fraudStatus === 'accept')
                ? 'berhasil'
                : null,
            'capture' => $statusCode === '200'
                && ($this->stringValue($payload['payment_type'] ?? null) === 'credit_card')
                && ($fraudStatus === '' || $fraudStatus === 'accept')
                    ? 'berhasil'
                    : null,
            'pending' => 'pending',
            'deny', 'cancel', 'failure' => 'gagal',
            'expire' => 'kedaluwarsa',
            default => null,
        };
    }

    private function minorUnits(mixed $amount): ?int
    {
        if (! is_string($amount) || ! preg_match('/\A(\d{1,10})(?:\.(\d{1,2}))?\z/', $amount, $matches)) {
            return null;
        }

        return ((int) $matches[1] * 100) + (int) str_pad($matches[2] ?? '', 2, '0');
    }

    private function transactionPaidAt(array $payload): mixed
    {
        $paidAt = $this->stringValue($payload['settlement_time'] ?? null)
            ?? $this->stringValue($payload['transaction_time'] ?? null);

        return $paidAt === null ? now() : Carbon::parse($paidAt, 'Asia/Jakarta')->utc();
    }

    private function stringValue(mixed $value): ?string
    {
        return is_string($value) || is_numeric($value) ? (string) $value : null;
    }
}
