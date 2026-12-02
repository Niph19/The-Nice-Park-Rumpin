<?php

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\MidtransSnapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function manualVerificationFixture(): array
{
    $staff = User::factory()->create(['role' => 'petugas']);
    $visitor = User::factory()->create(['role' => 'pengunjung']);
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum', 'name' => 'Tiket', 'description' => 'Tiket', 'terms_and_conditions' => null,
        'price_weekday' => 30000, 'price_holiday' => 35000, 'min_quantity' => 1, 'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-03-01', 'quota' => 100, 'booked' => 1, 'is_closed' => false, 'close_reason' => null,
    ]);
    $order = Order::query()->create([
        'booking_code' => 'TNP-MANUAL-001', 'user_id' => $visitor->id, 'product_id' => $productId,
        'daily_quota_id' => $quotaId, 'quantity' => 1, 'unit_price' => 30000,
        'total_amount' => 30000, 'status' => 'menunggu_pembayaran',
    ]);
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-MID-MANUAL-001', 'snap_token' => 'private-snap',
        'gross_amount' => 30000, 'status' => 'pending',
    ]);

    return [$staff, $order, $payment];
}

function manualVerificationResponse(Payment $payment, array $changes = []): object
{
    return (object) array_merge([
        'order_id' => $payment->midtrans_order_id, 'transaction_id' => 'midtrans-tx-001',
        'transaction_status' => 'settlement', 'status_code' => '200', 'gross_amount' => '30000.00',
        'currency' => 'IDR', 'payment_type' => 'bank_transfer', 'fraud_status' => 'accept',
        'settlement_time' => '2027-02-28 10:00:00',
    ], $changes);
}

it('verifies payment with Midtrans and records the staff verifier', function () {
    [$staff, $order, $payment] = manualVerificationFixture();
    $midtrans = Mockery::mock(MidtransSnapService::class);
    $midtrans->shouldReceive('transactionStatus')->once()->with($payment->midtrans_order_id)
        ->andReturn(manualVerificationResponse($payment));
    $this->app->instance(MidtransSnapService::class, $midtrans);

    $this->actingAs($staff)->post(route('management.payments.verify', $payment))
        ->assertRedirect()->assertSessionHas('payment_verification', 'verified');

    $this->assertDatabaseHas('payments', [
        'id' => $payment->id, 'status' => 'berhasil', 'verification_type' => 'manual', 'verified_by' => $staff->id,
    ]);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibayar']);
});

it('does not apply a Midtrans result when transaction amount does not match', function () {
    [$staff, $order, $payment] = manualVerificationFixture();
    $midtrans = Mockery::mock(MidtransSnapService::class);
    $midtrans->shouldReceive('transactionStatus')->once()
        ->andReturn(manualVerificationResponse($payment, ['gross_amount' => '1.00']));
    $this->app->instance(MidtransSnapService::class, $midtrans);

    $this->actingAs($staff)->post(route('management.payments.verify', $payment))
        ->assertRedirect()->assertSessionHas('payment_verification', 'mismatch');

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'pending', 'verified_by' => null]);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
});
