<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function addGeneralTicketProduct(array $overrides = []): int
{
    return DB::table('products')->insertGetId(array_merge([
        'category' => 'tiket_umum',
        'name' => 'Tiket Umum',
        'description' => 'Tiket masuk.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ], $overrides));
}

function addVisitQuota(string $date, int $quota = 100, int $booked = 0, bool $closed = false): void
{
    DB::table('daily_quotas')->insert([
        'visit_date' => $date,
        'quota' => $quota,
        'booked' => $booked,
        'is_closed' => $closed,
        'close_reason' => null,
    ]);
}

test('the visitor can choose a configured calendar date and open the public ticket order form', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));
    $productId = addGeneralTicketProduct();
    addVisitQuota('2027-01-02');

    $this->get(route('calendar.index', ['month' => '2027-01', 'product_id' => $productId]))
        ->assertSuccessful()
        ->assertViewHas('product', fn ($product) => $product?->id === $productId)
        ->assertSee(e(route('orders.create', ['product_id' => $productId, 'visit_date' => '2027-01-02'])), false);

    $this->actingAs(User::factory()->create())
        ->get(route('orders.create', ['product_id' => $productId, 'visit_date' => '2027-01-02']))
        ->assertSuccessful()
        ->assertSee('Tiket Umum')
        ->assertSee('2027-01-02')
        ->assertSee('Rp35.000')
        ->assertSee('name="quantity"', false);
});

test('a guest is redirected to login before opening the ticket order form and returned there after login', function () {
    $productId = addGeneralTicketProduct();
    $visitDate = now()->addDay()->toDateString();
    $intendedOrderUrl = route('orders.create', ['product_id' => $productId, 'visit_date' => $visitDate]);
    $visitor = User::factory()->create(['email' => 'visitor@example.test', 'password' => 'visitor-password']);

    $this->get($intendedOrderUrl)->assertRedirect(route('login'));

    $this->post(route('login.store'), [
        'email' => $visitor->email,
        'password' => 'visitor-password',
    ])->assertRedirect($intendedOrderUrl);
});

test('the visitor order stores a server calculated weekday price and reserves quota with the order', function () {
    $this->travelTo(now()->setDate(2027, 1, 4));
    $visitor = User::factory()->create();
    $productId = addGeneralTicketProduct();
    addVisitQuota('2027-01-05', 20);

    $this->actingAs($visitor)->post(route('orders.store'), [
        'product_id' => $productId,
        'visit_date' => '2027-01-05',
        'quantity' => 2,
        'unit_price' => 1,
        'total_amount' => 1,
    ])->assertRedirect();

    $order = DB::table('orders')->first();

    expect($order)->not->toBeNull()
        ->and($order->user_id)->toBe($visitor->id)
        ->and($order->booking_code)->not->toBeEmpty()
        ->and($order->status)->toBe('menunggu_pembayaran')
        ->and((float) $order->unit_price)->toBe(30000.0)
        ->and((float) $order->total_amount)->toBe(60000.0)
        ->and((int) DB::table('daily_quotas')->where('visit_date', '2027-01-05')->value('booked'))->toBe(2)
        ->and(Order::findOrFail($order->id)->statusLogs->pluck('status')->all())->toBe(['menunggu_pembayaran']);

    $this->get(route('orders.show', $order->id))
        ->assertSuccessful()
        ->assertSee('Rp60.000')
        ->assertSee($order->booking_code);

    $this->actingAs(User::factory()->create())->get(route('orders.show', $order->id))->assertNotFound();
});

test('weekend and configured national holiday use the product holiday price', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));
    $visitor = User::factory()->create();
    $productId = addGeneralTicketProduct();
    addVisitQuota('2027-01-02');
    addVisitQuota('2027-01-04');
    DB::table('holidays')->insert(['holiday_date' => '2027-01-04', 'name' => 'Libur Khusus']);

    foreach (['2027-01-02', '2027-01-04'] as $date) {
        $this->actingAs($visitor)->post(route('orders.store'), [
            'product_id' => $productId,
            'visit_date' => $date,
            'quantity' => 1,
        ])->assertRedirect();
    }

    expect(DB::table('orders')->orderBy('id')->pluck('unit_price')->map(fn ($price) => (float) $price)->all())
        ->toBe([35000.0, 35000.0]);
});

test('each order receives a unique booking code', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));
    $visitor = User::factory()->create();
    $productId = addGeneralTicketProduct();
    addVisitQuota('2027-01-02');
    addVisitQuota('2027-01-03');

    foreach (['2027-01-02', '2027-01-03'] as $date) {
        $this->actingAs($visitor)->post(route('orders.store'), [
            'product_id' => $productId,
            'visit_date' => $date,
            'quantity' => 1,
        ])->assertRedirect();
    }

    $codes = DB::table('orders')->pluck('booking_code');

    expect($codes)->toHaveCount(2)
        ->and($codes->unique())->toHaveCount(2);
});

test('unconfigured closed full and past dates cannot create an order or reserve quota', function () {
    $this->travelTo(now()->setDate(2027, 1, 2));
    $visitor = User::factory()->create();
    $productId = addGeneralTicketProduct();
    addVisitQuota('2027-01-03', 10, 0, true);
    addVisitQuota('2027-01-04', 10, 10);

    foreach (['2027-01-01', '2027-01-03', '2027-01-04', '2027-01-05'] as $date) {
        $this->actingAs($visitor)->post(route('orders.store'), [
            'product_id' => $productId,
            'visit_date' => $date,
            'quantity' => 1,
        ])->assertSessionHasErrors();
    }

    expect(DB::table('orders')->count())->toBe(0)
        ->and(DB::table('order_status_logs')->count())->toBe(0)
        ->and((int) DB::table('daily_quotas')->where('visit_date', '2027-01-04')->value('booked'))->toBe(10)
        ->and(DB::table('daily_quotas')->where('visit_date', '2027-01-05')->exists())->toBeFalse();
});

test('only active general ticket products can be ordered and guests must log in', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));
    $productId = addGeneralTicketProduct();
    $inactiveId = addGeneralTicketProduct(['name' => 'Nonaktif', 'is_active' => false]);
    $schoolPackageId = addGeneralTicketProduct(['category' => 'paket_sekolah', 'name' => 'Paket Sekolah']);
    addVisitQuota('2027-01-02');

    $this->post(route('orders.store'), [
        'product_id' => $productId,
        'visit_date' => '2027-01-02',
        'quantity' => 1,
    ])->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create(['role' => 'petugas']))
        ->post(route('orders.store'), [
            'product_id' => $productId,
            'visit_date' => '2027-01-02',
            'quantity' => 1,
        ])->assertForbidden();

    $visitor = User::factory()->create();
    foreach ([$inactiveId, $schoolPackageId] as $invalidProductId) {
        $this->actingAs($visitor)->post(route('orders.store'), [
            'product_id' => $invalidProductId,
            'visit_date' => '2027-01-02',
            'quantity' => 1,
        ])->assertSessionHasErrors('product_id');
    }

    expect(DB::table('orders')->count())->toBe(0)
        ->and((int) DB::table('daily_quotas')->where('visit_date', '2027-01-02')->value('booked'))->toBe(0);
});

test('product minimum and remaining quota are enforced without leaving a partial reservation', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));
    $visitor = User::factory()->create();
    $productId = addGeneralTicketProduct(['min_quantity' => 2]);
    addVisitQuota('2027-01-02', 10, 9);

    $this->actingAs($visitor)->post(route('orders.store'), [
        'product_id' => $productId,
        'visit_date' => '2027-01-02',
        'quantity' => 1,
    ])->assertSessionHasErrors('quantity');

    $this->actingAs($visitor)->post(route('orders.store'), [
        'product_id' => $productId,
        'visit_date' => '2027-01-02',
        'quantity' => 2,
    ])->assertSessionHasErrors('visit_date');

    expect(DB::table('orders')->count())->toBe(0)
        ->and((int) DB::table('daily_quotas')->where('visit_date', '2027-01-02')->value('booked'))->toBe(9);
});

test('the visitor cannot exceed ten active general tickets for the same date', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));
    $visitor = User::factory()->create();
    $productId = addGeneralTicketProduct();
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-01-02', 'quota' => 20, 'booked' => 10, 'is_closed' => false, 'close_reason' => null,
    ]);
    DB::table('orders')->insert([
        'booking_code' => 'TNP-EXISTING', 'user_id' => $visitor->id, 'product_id' => $productId,
        'daily_quota_id' => $quotaId, 'quantity' => 10, 'unit_price' => 30000,
        'total_amount' => 300000, 'status' => 'menunggu_pembayaran',
        'created_at' => now(), 'updated_at' => now(),
    ]);

    $this->actingAs($visitor)->post(route('orders.store'), [
        'product_id' => $productId,
        'visit_date' => '2027-01-02',
        'quantity' => 1,
    ])->assertSessionHasErrors([
        'quantity' => 'Batas tiket per akun adalah 10 tiket per hari.',
    ]);

    $this->get(route('orders.create', ['product_id' => $productId, 'visit_date' => '2027-01-02']))
        ->assertSuccessful()
        ->assertSee('Batas kuota atau batas 10 tiket per akun untuk tanggal ini sudah tercapai.')
        ->assertSee('disabled', false);

    expect(DB::table('orders')->count())->toBe(1)
        ->and((int) DB::table('daily_quotas')->where('visit_date', '2027-01-02')->value('booked'))->toBe(10);
});
