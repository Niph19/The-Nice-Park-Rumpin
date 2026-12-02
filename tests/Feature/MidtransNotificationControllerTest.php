<?php

use App\Models\Order;
use App\Models\PaymentWebhookLog;
use App\Models\User;
use App\Services\MidtransSnapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function createNotificationTestPayment(array $orderAttributes = []): array
{
    $owner = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum',
        'name' => 'Tiket Notifikasi',
        'description' => 'Tiket masuk.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-02-01',
        'quota' => 100,
        'booked' => 2,
        'is_closed' => false,
        'close_reason' => null,
    ]);
    $order = Order::create(array_merge([
        'booking_code' => 'TNP-NOTIFICATION-ORDER',
        'user_id' => $owner->id,
        'product_id' => $productId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => 30000,
        'total_amount' => 60000,
        'status' => 'menunggu_pembayaran',
    ], $orderAttributes));
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-NOTIFICATION-PAYMENT',
        'snap_token' => 'sandbox-snap-token',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);

    return [$order, $payment];
}

function signedMidtransPayload(array $overrides = []): array
{
    $payload = array_merge([
        'order_id' => 'TNP-NOTIFICATION-PAYMENT',
        'transaction_id' => 'midtrans-transaction-001',
        'transaction_status' => 'settlement',
        'status_code' => '200',
        'gross_amount' => '60000.00',
        'currency' => 'IDR',
        'payment_type' => 'bank_transfer',
        'fraud_status' => 'accept',
        'transaction_time' => '2026-12-02 10:00:00',
        'settlement_time' => '2026-12-02 10:01:00',
        'payer_email' => 'private@example.test',
    ], $overrides);
    $payload['signature_key'] = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'test-signature-secret');

    return $payload;
}

beforeEach(function (): void {
    config(['services.midtrans.signature_secret_key' => 'test-signature-secret']);
    config(['services.midtrans.server_key' => 'test-server-key']);

    $midtrans = Mockery::mock(MidtransSnapService::class);
    $midtrans->shouldReceive('transactionStatus')->andReturnUsing(function (string $orderId) {
        return (object) [
            'order_id' => $orderId,
            'transaction_id' => 'midtrans-transaction-001',
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'gross_amount' => '60000.00',
            'currency' => 'IDR',
            'payment_type' => 'bank_transfer',
            'fraud_status' => 'accept',
            'settlement_time' => '2026-12-02 10:01:00',
        ];
    });
    $this->app->instance(MidtransSnapService::class, $midtrans);
});

it('marks a matching settlement paid and stores a sanitized webhook log', function () {
    [$order, $payment] = createNotificationTestPayment();

    $this->postJson(route('midtrans.notifications'), signedMidtransPayload())
        ->assertOk()
        ->assertSeeText('OK');

    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'status' => 'berhasil',
        'verification_type' => 'otomatis',
    ]);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibayar']);
    $this->assertDatabaseHas('order_status_logs', [
        'order_id' => $order->id,
        'status' => 'dibayar',
        'note' => 'Pembayaran Midtrans terverifikasi.',
    ]);

    expect(PaymentWebhookLog::query()->sole()->payload)->not->toHaveKey('payer_email')
        ->not->toHaveKey('signature_key');
});

it('uses Midtrans status instead of the unsigned webhook status field', function () {
    [$order, $payment] = createNotificationTestPayment();

    $this->postJson(route('midtrans.notifications'), signedMidtransPayload([
        'transaction_status' => 'pending',
    ]))->assertOk();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'berhasil']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibayar']);
});

it('keeps an expired order expired when a late payment is verified for manual handling', function () {
    [$order, $payment] = createNotificationTestPayment([
        'status' => 'kedaluwarsa',
        'expires_at' => now()->subHour(),
    ]);
    DB::table('daily_quotas')->where('id', $order->daily_quota_id)->update(['booked' => 0]);

    $this->postJson(route('midtrans.notifications'), signedMidtransPayload())->assertOk();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'berhasil']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseCount('order_status_logs', 0);
});

it('does not change payment state when the notification signature is invalid', function () {
    [$order, $payment] = createNotificationTestPayment();
    $payload = signedMidtransPayload();
    $payload['signature_key'] = str_repeat('0', 128);

    $this->postJson(route('midtrans.notifications'), $payload)->assertOk();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'pending']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
    $this->assertDatabaseCount('payment_webhook_logs', 0);
});

it('does not let an invalid notification reserve the deduplication key for a real event', function () {
    [, $payment] = createNotificationTestPayment();
    $invalid = signedMidtransPayload();
    $invalid['signature_key'] = str_repeat('0', 128);

    $this->postJson(route('midtrans.notifications'), $invalid)->assertOk();
    $this->postJson(route('midtrans.notifications'), signedMidtransPayload())->assertOk();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'berhasil']);
    $this->assertDatabaseCount('payment_webhook_logs', 1);
});

it('does not change payment state when the signed amount differs from the order total', function () {
    [$order, $payment] = createNotificationTestPayment();

    $this->postJson(route('midtrans.notifications'), signedMidtransPayload(['gross_amount' => '60001.00']))
        ->assertOk();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'pending']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
    $this->assertDatabaseCount('order_status_logs', 0);
});

it('processes a duplicate signed transaction status only once', function () {
    [$order, $payment] = createNotificationTestPayment();
    $payload = signedMidtransPayload();

    $this->postJson(route('midtrans.notifications'), $payload)->assertOk();
    $this->postJson(route('midtrans.notifications'), $payload)->assertOk();

    $this->assertDatabaseCount('payment_webhook_logs', 1);
    $this->assertDatabaseCount('order_status_logs', 1);
    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'berhasil']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibayar']);
});

it('keeps paid payment and order status when an older pending notification arrives later', function () {
    [$order, $payment] = createNotificationTestPayment();
    $settlement = signedMidtransPayload();
    $pending = signedMidtransPayload([
        'transaction_id' => 'midtrans-transaction-002',
        'transaction_status' => 'pending',
        'settlement_time' => null,
    ]);

    $this->postJson(route('midtrans.notifications'), $settlement)->assertOk();
    $this->postJson(route('midtrans.notifications'), $pending)->assertOk();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'berhasil']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibayar']);
    $this->assertDatabaseCount('order_status_logs', 1);
});

it('acknowledges a valid notification for an unknown payment without changing an order', function () {
    $this->postJson(route('midtrans.notifications'), signedMidtransPayload())
        ->assertOk()
        ->assertSeeText('OK');

    $this->assertDatabaseHas('payment_webhook_logs', [
        'midtrans_order_id' => 'TNP-NOTIFICATION-PAYMENT',
        'payment_id' => null,
        'signature_valid' => true,
    ]);
});

it('asks Midtrans to retry when signature verification is not configured', function () {
    config(['services.midtrans.signature_secret_key' => null]);

    $this->postJson(route('midtrans.notifications'), signedMidtransPayload())->assertServiceUnavailable();

    $this->assertDatabaseCount('payment_webhook_logs', 0);
});

it('asks Midtrans to retry when server-side status verification fails', function () {
    [, $payment] = createNotificationTestPayment();
    $midtrans = Mockery::mock(MidtransSnapService::class);
    $midtrans->shouldReceive('transactionStatus')->once()->andThrow(new RuntimeException('Gateway unavailable'));
    $this->app->instance(MidtransSnapService::class, $midtrans);

    $this->postJson(route('midtrans.notifications'), signedMidtransPayload())->assertServiceUnavailable();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'pending']);
    $this->assertDatabaseCount('payment_webhook_logs', 0);
});

it('does not trust a notification when the server-side transaction identity differs', function () {
    [$order, $payment] = createNotificationTestPayment();
    $midtrans = Mockery::mock(MidtransSnapService::class);
    $midtrans->shouldReceive('transactionStatus')->once()->andReturn((object) [
        'order_id' => $payment->midtrans_order_id,
        'transaction_id' => 'different-transaction',
        'transaction_status' => 'settlement',
        'status_code' => '200',
        'gross_amount' => '60000.00',
        'currency' => 'IDR',
    ]);
    $this->app->instance(MidtransSnapService::class, $midtrans);

    $this->postJson(route('midtrans.notifications'), signedMidtransPayload())->assertOk();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'pending']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
});
