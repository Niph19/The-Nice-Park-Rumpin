<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('staff can monitor and filter payments without exposing the page to visitors', function () {
    $staff = User::factory()->create(['role' => 'petugas']);
    $visitor = User::factory()->create(['role' => 'pengunjung', 'name' => 'Nadia Putri']);
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum', 'name' => 'Tiket Umum', 'description' => 'Tiket.',
        'terms_and_conditions' => null, 'price_weekday' => 30000, 'price_holiday' => 35000,
        'min_quantity' => 1, 'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-06-01', 'quota' => 100, 'booked' => 1, 'is_closed' => false, 'close_reason' => null,
    ]);
    $order = Order::query()->create([
        'booking_code' => 'TNP-PAY-MON-001', 'user_id' => $visitor->id, 'product_id' => $productId,
        'daily_quota_id' => $quotaId, 'quantity' => 1, 'unit_price' => 30000,
        'total_amount' => 30000, 'status' => 'menunggu_pembayaran',
    ]);
    $pendingPayment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-MID-PENDING-001', 'snap_token' => 'private-snap-token',
        'gross_amount' => 30000, 'status' => 'pending',
    ]);
    $order->payments()->create([
        'midtrans_order_id' => 'TNP-MID-FAILED-001', 'snap_token' => 'private-snap-token',
        'gross_amount' => 30000, 'status' => 'gagal',
    ]);

    $this->get(route('management.payments.index'))->assertRedirect('/management/login');

    $this->actingAs($staff)->get(route('management.payments.index', ['status' => 'pending']))
        ->assertOk()
        ->assertSee($pendingPayment->midtrans_order_id)
        ->assertSee($order->booking_code)
        ->assertDontSee('TNP-MID-FAILED-001')
        ->assertDontSee('private-snap-token');

    $this->actingAs($staff)->get(route('management.payments.index', ['visit_date' => '2027-06-01']))
        ->assertOk()
        ->assertSee($pendingPayment->midtrans_order_id);

    $this->actingAs($staff)->get(route('management.payments.index', ['search' => 'Nadia Putri']))
        ->assertOk()
        ->assertSee($pendingPayment->midtrans_order_id);

    $this->actingAs($visitor)->get(route('management.payments.index'))->assertForbidden();
});
