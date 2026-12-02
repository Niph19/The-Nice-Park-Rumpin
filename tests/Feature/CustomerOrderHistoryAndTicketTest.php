<?php

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function createCustomerOrderFixture(User $owner, string $status = 'menunggu_pembayaran'): Order
{
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum',
        'name' => 'Tiket Umum Uji',
        'description' => 'Tiket masuk.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->where('visit_date', '2027-03-01')->value('id')
        ?? DB::table('daily_quotas')->insertGetId([
            'visit_date' => '2027-03-01',
            'quota' => 100,
            'booked' => 2,
            'is_closed' => false,
            'close_reason' => null,
        ]);
    $order = Order::query()->create([
        'booking_code' => 'TNP-ORDER-'.Str::ulid(),
        'user_id' => $owner->id,
        'product_id' => $productId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => 30000,
        'total_amount' => 60000,
        'status' => $status,
    ]);
    $order->statusLogs()->create(['status' => $status]);

    return $order;
}

function createCustomerOrderPayment(Order $order, string $status, string $orderId): Payment
{
    return $order->payments()->create([
        'midtrans_order_id' => $orderId,
        'snap_token' => 'test-snap-token',
        'gross_amount' => $order->total_amount,
        'status' => $status,
    ]);
}

function createCustomerETicket(Order $order): ETicket
{
    return ETicket::query()->create([
        'order_id' => $order->id,
        'qr_token' => Str::random(64),
        'status' => 'belum_dipakai',
        'issued_at' => now(),
    ]);
}

it('lists only the visitor’s own orders and shows the latest payment status', function () {
    $owner = User::factory()->create();
    $otherVisitor = User::factory()->create();
    $order = createCustomerOrderFixture($owner);
    $otherOrder = createCustomerOrderFixture($otherVisitor);
    createCustomerOrderPayment($order, 'gagal', 'TNP-PAY-OLD-'.Str::ulid());
    createCustomerOrderPayment($order, 'pending', 'TNP-PAY-NEW-'.Str::ulid());

    $this->actingAs($owner)->get(route('orders.index'))
        ->assertOk()
        ->assertSee($order->booking_code)
        ->assertSee($order->product->name)
        ->assertSee('Menunggu')
        ->assertDontSee($otherOrder->booking_code);
});

it('paginates the visitor’s own order history', function () {
    $owner = User::factory()->create();

    for ($index = 0; $index < 11; $index++) {
        createCustomerOrderFixture($owner);
    }

    $this->actingAs($owner)->get(route('orders.index'))
        ->assertOk()
        ->assertSee('page=2')
        ->assertSee('Halaman')
        ->assertSee('Selanjutnya')
        ->assertSee('data-aria-en="Order history pages"', false);
});

it('shows a cost breakdown, status timeline, and ticket link for a paid order', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $order = createCustomerOrderFixture($owner);
    $order->update(['status' => 'dibayar']);
    $order->statusLogs()->create(['status' => 'dibayar', 'note' => 'Pembayaran terverifikasi.']);
    createCustomerOrderPayment($order, 'berhasil', 'TNP-PAY-'.Str::ulid());
    $ticket = createCustomerETicket($order);

    $this->actingAs($owner)->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('Rincian biaya')
        ->assertSee('2 × Rp30.000')
        ->assertSee('Rp60.000')
        ->assertSee('Riwayat status')
        ->assertSee('Menunggu pembayaran')
        ->assertSee('Dibayar')
        ->assertSee(route('tickets.download', $ticket));
});

it('downloads a PNG e-ticket only for its owning visitor', function () {
    $owner = User::factory()->create();
    $otherVisitor = User::factory()->create();
    $order = createCustomerOrderFixture($owner, 'dibayar');
    $ticket = createCustomerETicket($order);

    $this->actingAs($otherVisitor)->get(route('tickets.download', $ticket))->assertNotFound();

    $response = $this->actingAs($owner)->get(route('tickets.download', $ticket));

    $response->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Content-Disposition', 'attachment; filename="e-ticket-'.Str::slug($order->booking_code).'.png"');
    expect(substr($response->getContent(), 0, 8))->toBe("\x89PNG\r\n\x1a\n");
});

it('does not allow a ticket download before the order payment is verified', function () {
    $owner = User::factory()->create();
    $order = createCustomerOrderFixture($owner);
    $ticket = createCustomerETicket($order);

    $this->actingAs($owner)->get(route('tickets.download', $ticket))->assertNotFound();
});

it('requires a visitor account for order history', function () {
    $this->get(route('orders.index'))->assertRedirect(route('login'));

    $staff = User::factory()->create(['role' => 'petugas']);
    $this->actingAs($staff)->get(route('orders.index'))->assertForbidden();
});
