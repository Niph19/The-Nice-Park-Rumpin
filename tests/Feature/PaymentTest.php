<?php

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\MidtransNotificationService;
use App\Services\MidtransSnapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function createPaymentTestOrder(User $owner, array $attributes = []): Order
{
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum',
        'name' => 'Tiket Umum',
        'description' => 'Tiket masuk.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->where('visit_date', '2027-01-02')->value('id')
        ?? DB::table('daily_quotas')->insertGetId([
            'visit_date' => '2027-01-02',
            'quota' => 100,
            'booked' => 2,
            'is_closed' => false,
            'close_reason' => null,
        ]);

    return Order::create(array_merge([
        'booking_code' => 'TNP-PAYMENT-BOOKING',
        'user_id' => $owner->id,
        'product_id' => $productId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => 30000,
        'total_amount' => 60000,
        'status' => 'menunggu_pembayaran',
    ], $attributes));
}

function configureMidtransForPaymentTests(): void
{
    config([
        'services.midtrans.server_key' => 'test-server-key',
        'services.midtrans.client_key' => 'test-client-key',
    ]);
}

it('creates a Snap token from the stored order total and renders the owner checkout', function () {
    $this->travelTo(now());
    $owner = User::factory()->create();
    $order = createPaymentTestOrder($owner);
    configureMidtransForPaymentTests();
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldReceive('createTransaction')
        ->once()
        ->with(Mockery::on(fn (array $payload): bool => preg_match('/^TNP-PAY-[0-9A-HJKMNP-TV-Z]{26}$/', $payload['transaction_details']['order_id']) === 1
            && $payload['transaction_details']['gross_amount'] === 60000
            && $payload['page_expiry'] === ['duration' => 24, 'unit' => 'hours']
            && $payload['callbacks']['finish'] === route('orders.payments.finish', $order)))
        ->andReturn((object) ['token' => 'sandbox-snap-token']);
    $this->app->instance(MidtransSnapService::class, $snap);

    $response = $this->actingAs($owner)->post(route('orders.payments.store', $order));

    $payment = Payment::query()->sole();
    $response->assertRedirect(route('payments.show', $payment));
    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'snap_token' => 'sandbox-snap-token',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
    expect($order->fresh()->expires_at->timestamp)->toBe(now()->addHours(24)->timestamp);

    $this->get(route('payments.show', $payment))
        ->assertOk()
        ->assertSee('Batas waktu pembayaran:')
        ->assertSee('WIB')
        ->assertSee('test-client-key')
        ->assertSee('sandbox-snap-token')
        ->assertSee('onSuccess')
        ->assertSee('onPending')
        ->assertSee('onError')
        ->assertDontSee('test-server-key');
});

it('reuses a pending Snap attempt without creating another transaction', function () {
    $owner = User::factory()->create();
    $order = createPaymentTestOrder($owner);
    configureMidtransForPaymentTests();
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldReceive('createTransaction')->once()->andReturn((object) ['token' => 'sandbox-snap-token']);
    $this->app->instance(MidtransSnapService::class, $snap);

    $first = $this->actingAs($owner)->post(route('orders.payments.store', $order));
    $second = $this->actingAs($owner)->post(route('orders.payments.store', $order));

    $first->assertRedirect($second->headers->get('Location'));
    $this->assertDatabaseCount('payments', 1);
});

it('does not let another visitor view or pay an order payment', function () {
    $owner = User::factory()->create();
    $otherVisitor = User::factory()->create();
    $order = createPaymentTestOrder($owner);
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-PAY-EXISTING',
        'snap_token' => 'sandbox-snap-token',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);
    configureMidtransForPaymentTests();
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldNotReceive('createTransaction');
    $this->app->instance(MidtransSnapService::class, $snap);

    $this->actingAs($otherVisitor)->get(route('payments.show', $payment))->assertNotFound();
    $this->actingAs($otherVisitor)->post(route('orders.payments.store', $order))->assertNotFound();

    $this->assertDatabaseCount('payments', 1);
});

it('forbids staff from using visitor payment routes', function () {
    $staff = User::factory()->create(['role' => 'petugas']);
    $order = createPaymentTestOrder($staff);

    $this->actingAs($staff)->post(route('orders.payments.store', $order))->assertForbidden();
});

it('requires Midtrans credentials before creating a payment', function () {
    $owner = User::factory()->create();
    $order = createPaymentTestOrder($owner);
    config(['services.midtrans.server_key' => null, 'services.midtrans.client_key' => null]);
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldNotReceive('createTransaction');
    $this->app->instance(MidtransSnapService::class, $snap);

    $this->actingAs($owner)->from(route('orders.show', $order))->post(route('orders.payments.store', $order))
        ->assertRedirect(route('orders.show', $order))
        ->assertSessionHasErrors('payment');

    $this->assertDatabaseCount('payments', 0);
});

it('keeps the order unpaid when Snap token creation fails', function () {
    $owner = User::factory()->create();
    $order = createPaymentTestOrder($owner);
    configureMidtransForPaymentTests();
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldReceive('createTransaction')->once()->andThrow(new RuntimeException('Sandbox unavailable'));
    $this->app->instance(MidtransSnapService::class, $snap);

    $this->actingAs($owner)->from(route('orders.show', $order))->post(route('orders.payments.store', $order))
        ->assertRedirect(route('orders.show', $order))
        ->assertSessionHasErrors('payment');

    $this->assertDatabaseCount('payments', 0);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
});

it('rejects an order that is already paid or past its deadline', function () {
    $owner = User::factory()->create();
    $paidOrder = createPaymentTestOrder($owner, ['status' => 'dibayar']);
    $expiredOrder = createPaymentTestOrder($owner, [
        'booking_code' => 'TNP-EXPIRED-BOOKING',
        'expires_at' => now()->subMinute(),
    ]);
    configureMidtransForPaymentTests();
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldNotReceive('createTransaction');
    $this->app->instance(MidtransSnapService::class, $snap);

    $this->actingAs($owner)->post(route('orders.payments.store', $paidOrder))->assertConflict();
    $this->actingAs($owner)->post(route('orders.payments.store', $expiredOrder))->assertConflict();

    $this->assertDatabaseCount('payments', 0);
});

it('checks payment status with Midtrans when the visitor returns from Snap', function () {
    $owner = User::factory()->create();
    $order = createPaymentTestOrder($owner);
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-PAY-RETURN',
        'snap_token' => 'sandbox-snap-token',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);
    $verified = (object) ['transaction_status' => 'pending'];
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldReceive('transactionStatus')->once()->with($payment->midtrans_order_id)->andReturn($verified);
    $notifications = Mockery::mock(MidtransNotificationService::class);
    $notifications->shouldReceive('applyVerifiedStatus')
        ->once()
        ->with(Mockery::on(fn (Payment $candidate): bool => $candidate->is($payment)), $verified)
        ->andReturnTrue();
    $this->app->instance(MidtransSnapService::class, $snap);
    $this->app->instance(MidtransNotificationService::class, $notifications);

    $this->actingAs($owner)->get(route('orders.payments.finish', $order))
        ->assertRedirect(route('orders.show', $order));
});

it('checks payment status only for its owning visitor', function () {
    $owner = User::factory()->create();
    $otherVisitor = User::factory()->create();
    $order = createPaymentTestOrder($owner);
    $order->payments()->create([
        'midtrans_order_id' => 'TNP-PAY-OWNER',
        'snap_token' => 'sandbox-snap-token',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldNotReceive('transactionStatus');
    $this->app->instance(MidtransSnapService::class, $snap);

    $this->actingAs($otherVisitor)->post(route('orders.payments.status', $order))->assertNotFound();
});

it('keeps the order pending when the Midtrans status check fails', function () {
    $owner = User::factory()->create();
    $order = createPaymentTestOrder($owner);
    $order->payments()->create([
        'midtrans_order_id' => 'TNP-PAY-UNAVAILABLE',
        'snap_token' => 'sandbox-snap-token',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldReceive('transactionStatus')->once()->andThrow(new RuntimeException('Sandbox unavailable'));
    $this->app->instance(MidtransSnapService::class, $snap);

    $this->actingAs($owner)->post(route('orders.payments.status', $order))
        ->assertRedirect(route('orders.show', $order))
        ->assertSessionHas('payment_status_message.id', 'Pembayaran belum terkonfirmasi. Jika baru membayar, tunggu sebentar lalu periksa lagi.');
    $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
});
