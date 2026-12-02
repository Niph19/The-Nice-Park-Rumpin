<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function reportOrder(string $createdAt, string $status, int $amount): Order
{
    $visitor = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum', 'name' => 'Tiket', 'description' => 'Tiket', 'terms_and_conditions' => null,
        'price_weekday' => $amount, 'price_holiday' => $amount, 'min_quantity' => 1, 'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->where('visit_date', '2027-01-10')->value('id') ?? DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-01-10', 'quota' => 100, 'booked' => 1, 'is_closed' => false, 'close_reason' => null,
    ]);

    $order = Order::query()->create([
        'booking_code' => 'TNP-REPORT-'.str()->ulid(), 'user_id' => $visitor->id, 'product_id' => $productId,
        'daily_quota_id' => $quotaId, 'quantity' => 1, 'unit_price' => $amount, 'total_amount' => $amount,
        'status' => $status, 'created_at' => $createdAt, 'updated_at' => $createdAt,
    ]);
    $order->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();

    return $order;
}

it('shows period order totals and counts only paid orders as revenue', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->travelTo(now()->setDate(2027, 3, 1));
    reportOrder('2027-01-05 10:00:00', 'dibayar', 30000);
    reportOrder('2027-01-15 10:00:00', 'menunggu_pembayaran', 50000);
    reportOrder('2027-02-01 10:00:00', 'dibayar', 70000);

    $this->actingAs($admin)->get(route('management.reports.index', ['year' => 2027, 'month' => 1]))
        ->assertOk()->assertSee('Rp30.000')->assertSee('Rp80.000');

    $this->actingAs($admin)->get(route('management.reports.index', ['year' => 2027]))
        ->assertOk()->assertSee('Rp100.000');
});

it('restricts reports to admins and downloads a PDF', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $staff = User::factory()->create(['role' => 'petugas']);
    $this->actingAs($staff)->get(route('management.reports.index'))->assertForbidden();

    $response = $this->actingAs($admin)->get(route('management.reports.pdf', ['year' => 2027]));
    $response->assertOk()->assertHeader('content-type', 'application/pdf');
    expect($response->getContent())->toStartWith('%PDF-');
});

it('reports verified revenue in the period the payment was received', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->travelTo(now()->setDate(2027, 3, 1));
    $order = reportOrder('2027-01-20 10:00:00', 'dibayar', 45000);
    $order->payments()->create([
        'midtrans_order_id' => 'TNP-REPORT-PAYMENT-001', 'snap_token' => 'test-token',
        'gross_amount' => 45000, 'status' => 'berhasil', 'paid_at' => '2027-02-02 10:00:00',
    ]);

    $this->actingAs($admin)->get(route('management.reports.index', ['year' => 2027, 'month' => 1]))
        ->assertOk()->assertSee('Rp0');
    $this->actingAs($admin)->get(route('management.reports.index', ['year' => 2027, 'month' => 2]))
        ->assertOk()->assertSee('Rp45.000');
});
