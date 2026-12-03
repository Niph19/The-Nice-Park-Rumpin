<?php

use App\Models\ETicket;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function gateTicketFixture(string $visitDate, string $orderStatus = 'dibayar'): array
{
    $staff = User::factory()->create(['role' => 'petugas']);
    $visitor = User::factory()->create(['role' => 'pengunjung']);
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum', 'name' => 'Tiket', 'description' => 'Tiket', 'terms_and_conditions' => null,
        'price_weekday' => 30000, 'price_holiday' => 35000, 'min_quantity' => 1, 'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => $visitDate, 'quota' => 100, 'booked' => 1, 'is_closed' => false, 'close_reason' => null,
    ]);
    $order = Order::query()->create([
        'booking_code' => 'TNP-GATE-'.Str::ulid(), 'user_id' => $visitor->id, 'product_id' => $productId,
        'daily_quota_id' => $quotaId, 'quantity' => 1, 'unit_price' => 30000,
        'total_amount' => 30000, 'status' => $orderStatus,
    ]);
    $ticket = ETicket::query()->create([
        'order_id' => $order->id, 'qr_token' => Str::random(64), 'status' => 'belum_dipakai', 'issued_at' => now(),
    ]);

    return [$staff, $order, $ticket];
}

it('validates a paid ticket once on its visit date and completes its order', function () {
    $this->travelTo(Carbon::parse('2027-03-01 01:00:00', 'Asia/Jakarta')->utc());
    [$staff, $order, $ticket] = gateTicketFixture('2027-03-01');

    $this->actingAs($staff)->post(route('management.tickets.validate'), ['qr_token' => $ticket->qr_token])
        ->assertRedirect()->assertSessionHas('ticket_validation', 'valid');

    $this->assertDatabaseHas('e_tickets', [
        'id' => $ticket->id, 'status' => 'dipakai', 'validated_by' => $staff->id,
    ]);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'selesai']);
    $this->actingAs($staff)->post(route('management.tickets.validate'), ['qr_token' => $ticket->qr_token])
        ->assertSessionHas('ticket_validation', 'invalid');
});

it('allows staff to validate an e-ticket using its printed booking code', function () {
    $this->travelTo(Carbon::parse('2027-03-01 12:00:00', 'Asia/Jakarta')->utc());
    [$staff, $order] = gateTicketFixture('2027-03-01');

    $this->actingAs($staff)->post(route('management.tickets.validate'), ['qr_token' => $order->booking_code])
        ->assertRedirect()->assertSessionHas('ticket_validation', 'valid');
});

it('rejects a ticket before or after its visit date without changing it', function () {
    $this->travelTo(now()->setDate(2027, 3, 1));
    [$staff, $order, $ticket] = gateTicketFixture('2027-03-02');

    $this->actingAs($staff)->post(route('management.tickets.validate'), ['qr_token' => $ticket->qr_token])
        ->assertSessionHas('ticket_validation', 'invalid');

    $this->assertDatabaseHas('e_tickets', ['id' => $ticket->id, 'status' => 'belum_dipakai', 'used_at' => null]);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibayar']);
});
