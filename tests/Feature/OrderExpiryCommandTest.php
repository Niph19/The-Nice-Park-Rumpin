<?php

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\MidtransSnapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function createExpiryTestPayment(array $orderAttributes = []): array
{
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum',
        'name' => 'Tiket Kedaluwarsa',
        'description' => 'Tiket masuk.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-03-01',
        'quota' => 100,
        'booked' => 2,
        'is_closed' => false,
        'close_reason' => null,
    ]);
    $order = Order::create(array_merge([
        'booking_code' => 'TNP-EXPIRY-ORDER',
        'user_id' => $user->id,
        'product_id' => $productId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => 30000,
        'total_amount' => 60000,
        'status' => 'menunggu_pembayaran',
        'expires_at' => now()->subMinute(),
    ], $orderAttributes));
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-EXPIRY-PAYMENT',
        'snap_token' => 'sandbox-snap-token',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);

    return [$order, $payment, $quotaId];
}

function expiryProviderStatus(Payment $payment, array $overrides = []): object
{
    return (object) array_merge([
        'order_id' => $payment->midtrans_order_id,
        'transaction_id' => 'midtrans-expiry-transaction',
        'transaction_status' => 'expire',
        'status_code' => '202',
        'gross_amount' => '60000.00',
        'currency' => 'IDR',
        'payment_type' => 'bank_transfer',
        'fraud_status' => 'accept',
    ], $overrides);
}

function mockExpiryStatus(mixed $status): void
{
    $midtrans = Mockery::mock(MidtransSnapService::class);
    $expectation = $midtrans->shouldReceive('transactionStatus')->once();

    if ($status instanceof Throwable) {
        $expectation->andThrow($status);
    } else {
        $expectation->andReturn($status);
    }

    app()->instance(MidtransSnapService::class, $midtrans);
}

it('expires an unpaid order after Midtrans confirms the transaction expired and releases quota once', function () {
    [$order, $payment, $quotaId] = createExpiryTestPayment();
    mockExpiryStatus(expiryProviderStatus($payment));

    $this->artisan('orders:expire-unpaid')->assertExitCode(0);
    $this->artisan('orders:expire-unpaid')->assertExitCode(0);

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);
    $this->assertDatabaseCount('order_status_logs', 1);
});

it('marks a provider-confirmed settlement paid and keeps its quota reservation', function () {
    [$order, $payment, $quotaId] = createExpiryTestPayment();
    mockExpiryStatus(expiryProviderStatus($payment, [
        'transaction_status' => 'settlement',
        'status_code' => '200',
        'settlement_time' => now()->subMinutes(2)->toDateTimeString(),
    ]));

    $this->artisan('orders:expire-unpaid')->assertExitCode(0);

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'berhasil']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibayar']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 2]);
});

it('rechecks a previously failed attempt before releasing quota', function () {
    [$order, $payment, $quotaId] = createExpiryTestPayment();
    $payment->update(['status' => 'gagal']);
    mockExpiryStatus(expiryProviderStatus($payment, [
        'transaction_status' => 'settlement',
        'status_code' => '200',
        'settlement_time' => now()->subMinutes(2)->toDateTimeString(),
    ]));

    $this->artisan('orders:expire-unpaid')->assertExitCode(0);

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'berhasil']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibayar']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 2]);
});

it('keeps the reservation and retries later when Midtrans is unavailable', function () {
    [$order, $payment, $quotaId] = createExpiryTestPayment();
    mockExpiryStatus(new RuntimeException('Sandbox unavailable', 503));

    $this->artisan('orders:expire-unpaid')->assertExitCode(0);

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'pending']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 2]);
});

it('expires an unused Snap page when Midtrans has no transaction after its deadline', function () {
    [$order, $payment, $quotaId] = createExpiryTestPayment();
    mockExpiryStatus(new RuntimeException('Transaction not found', 404));

    $this->artisan('orders:expire-unpaid')->assertExitCode(0);

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);
});

it('extends the order deadline to Midtrans payment-method expiry while still pending', function () {
    [$order, $payment, $quotaId] = createExpiryTestPayment();
    $expectedExpiry = now()->addMinutes(15);
    $expiryTime = $expectedExpiry->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s');
    mockExpiryStatus(expiryProviderStatus($payment, [
        'transaction_status' => 'pending',
        'expiry_time' => $expiryTime,
    ]));

    $this->artisan('orders:expire-unpaid')->assertExitCode(0);

    expect($order->fresh()->expires_at->utc()->timestamp)->toBe($expectedExpiry->utc()->timestamp);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 2]);
});
