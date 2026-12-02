<?php

use App\Models\ETicket;
use App\Models\Order;
use App\Models\SchoolRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('petugas and admin can monitor orders with date, category, and search filters', function (string $role) {
    $staff = User::factory()->create(['role' => $role]);
    $visitorA = User::factory()->create(['role' => 'pengunjung', 'name' => 'Andi Pratama', 'email' => 'andi@example.test']);
    $visitorB = User::factory()->create(['role' => 'pengunjung', 'name' => 'Rina Sari', 'email' => 'rina@example.test']);

    $ticketId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum',
        'name' => 'Tiket Umum',
        'description' => 'Tiket umum.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ]);
    $groupId = DB::table('products')->insertGetId([
        'category' => 'paket_rombongan',
        'name' => 'Paket Rombongan',
        'description' => 'Paket rombongan.',
        'terms_and_conditions' => null,
        'price_weekday' => 25000,
        'price_holiday' => 30000,
        'min_quantity' => 10,
        'is_active' => true,
    ]);
    $schoolId = DB::table('products')->insertGetId([
        'category' => 'paket_sekolah',
        'name' => 'Paket Sekolah',
        'description' => 'Paket sekolah.',
        'terms_and_conditions' => null,
        'price_weekday' => 20000,
        'price_holiday' => 25000,
        'min_quantity' => 30,
        'is_active' => true,
    ]);

    $quotaDay1 = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-06-01',
        'quota' => 200,
        'booked' => 15,
        'is_closed' => false,
        'close_reason' => null,
    ]);
    $quotaDay2 = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-06-02',
        'quota' => 200,
        'booked' => 30,
        'is_closed' => false,
        'close_reason' => null,
    ]);

    $orderGeneral = Order::query()->create([
        'booking_code' => 'TNP-MON-GEN1',
        'user_id' => $visitorA->id,
        'product_id' => $ticketId,
        'daily_quota_id' => $quotaDay1,
        'quantity' => 2,
        'unit_price' => 30000,
        'total_amount' => 60000,
        'status' => 'dibayar',
    ]);
    $orderGroup = Order::query()->create([
        'booking_code' => 'TNP-MON-GRP1',
        'user_id' => $visitorB->id,
        'product_id' => $groupId,
        'daily_quota_id' => $quotaDay1,
        'quantity' => 10,
        'unit_price' => 25000,
        'total_amount' => 250000,
        'status' => 'menunggu_pembayaran',
    ]);
    $schoolRequest = SchoolRequest::query()->create([
        'user_id' => $visitorB->id,
        'product_id' => $schoolId,
        'school_name' => 'SMP Harapan Bangsa',
        'pic_name' => 'Ibu Rina',
        'contact_phone' => '08123456789',
        'visit_date' => '2027-06-02',
        'participant_count' => 30,
        'status' => 'disetujui',
    ]);
    $orderSchool = Order::query()->create([
        'booking_code' => 'TNP-MON-SCH1',
        'user_id' => $visitorB->id,
        'product_id' => $schoolId,
        'daily_quota_id' => $quotaDay2,
        'school_request_id' => $schoolRequest->id,
        'quantity' => 30,
        'unit_price' => 20000,
        'total_amount' => 600000,
        'status' => 'menunggu_pembayaran',
    ]);

    $this->actingAs($staff)
        ->get(route('management.orders.index'))
        ->assertSuccessful()
        ->assertSee($orderGeneral->booking_code)
        ->assertSee($orderGroup->booking_code)
        ->assertSee($orderSchool->booking_code);

    $this->actingAs($staff)
        ->get(route('management.orders.index', ['category' => 'paket_rombongan']))
        ->assertSuccessful()
        ->assertSee($orderGroup->booking_code)
        ->assertDontSee($orderGeneral->booking_code)
        ->assertDontSee($orderSchool->booking_code);

    $this->actingAs($staff)
        ->get(route('management.orders.index', ['visit_date' => '2027-06-02']))
        ->assertSuccessful()
        ->assertSee($orderSchool->booking_code)
        ->assertDontSee($orderGeneral->booking_code);

    $this->actingAs($staff)
        ->get(route('management.orders.index', ['search' => 'SMP Harapan']))
        ->assertSuccessful()
        ->assertSee($orderSchool->booking_code)
        ->assertDontSee($orderGeneral->booking_code);

    $this->actingAs($staff)
        ->get(route('management.orders.index', ['search' => 'NO-MATCH-CODE']))
        ->assertSuccessful()
        ->assertSee('Tidak ada pesanan yang sesuai dengan filter.');
})->with(['petugas', 'admin']);

test('management order detail shows stored snapshot, payments, status timeline, and hides raw qr token', function () {
    $petugas = User::factory()->create(['role' => 'petugas']);
    $visitor = User::factory()->create(['role' => 'pengunjung', 'name' => 'Budi Santoso']);

    $ticketId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum',
        'name' => 'Tiket Umum',
        'description' => 'Tiket umum.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-06-10',
        'quota' => 100,
        'booked' => 2,
        'is_closed' => false,
        'close_reason' => null,
    ]);

    $order = Order::query()->create([
        'booking_code' => 'TNP-DET-001',
        'user_id' => $visitor->id,
        'product_id' => $ticketId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => 30000,
        'total_amount' => 60000,
        'status' => 'dibayar',
    ]);
    $order->statusLogs()->create(['status' => 'menunggu_pembayaran', 'note' => 'Pesanan dibuat.']);
    $order->statusLogs()->create(['status' => 'dibayar', 'note' => 'Pembayaran terverifikasi.']);
    $order->payments()->create([
        'midtrans_order_id' => 'MID-DET-001',
        'snap_token' => 'snap-det-001',
        'payment_method' => 'qris',
        'gross_amount' => 60000,
        'status' => 'berhasil',
        'verification_type' => 'otomatis',
    ]);
    ETicket::query()->create([
        'order_id' => $order->id,
        'qr_token' => 'SECRET-RAW-QR-TOKEN-XYZ',
        'status' => 'belum_dipakai',
        'issued_at' => now(),
    ]);

    $this->actingAs($petugas)
        ->get(route('management.orders.show', $order))
        ->assertSuccessful()
        ->assertSee('TNP-DET-001')
        ->assertSee('Budi Santoso')
        ->assertSee('Rp30.000')
        ->assertSee('Rp60.000')
        ->assertSee('MID-DET-001')
        ->assertSee('Pembayaran terverifikasi.')
        ->assertSee('Diterbitkan pada')
        ->assertDontSee('SECRET-RAW-QR-TOKEN-XYZ');
});

test('visitors and guests cannot access management order monitoring', function () {
    $visitor = User::factory()->create(['role' => 'pengunjung']);

    $this->get(route('management.orders.index'))->assertRedirect('/management/login');
    $this->actingAs($visitor)->get(route('management.orders.index'))->assertForbidden();
});
