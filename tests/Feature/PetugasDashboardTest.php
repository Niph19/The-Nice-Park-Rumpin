<?php

use App\Models\Order;
use App\Models\SchoolRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('petugas dashboard displays todays orders, pending school requests, and pending payments', function () {
    $petugas = User::factory()->create(['role' => 'petugas', 'name' => 'Petugas Operasional']);
    $visitor = User::factory()->create(['role' => 'pengunjung', 'name' => 'Siti Pengunjung']);

    $ticketProductId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum',
        'name' => 'Tiket Umum',
        'description' => 'Tiket masuk.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ]);
    $schoolProductId = DB::table('products')->insertGetId([
        'category' => 'paket_sekolah',
        'name' => 'Paket Sekolah',
        'description' => 'Paket sekolah.',
        'terms_and_conditions' => null,
        'price_weekday' => 20000,
        'price_holiday' => 25000,
        'min_quantity' => 30,
        'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-05-01',
        'quota' => 200,
        'booked' => 2,
        'is_closed' => false,
        'close_reason' => null,
    ]);

    $todayOrder = Order::query()->create([
        'booking_code' => 'TNP-TODAY-1',
        'user_id' => $visitor->id,
        'product_id' => $ticketProductId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => 30000,
        'total_amount' => 60000,
        'status' => 'menunggu_pembayaran',
    ]);

    $yesterdayOrder = Order::query()->create([
        'booking_code' => 'TNP-YEST-1',
        'user_id' => $visitor->id,
        'product_id' => $ticketProductId,
        'daily_quota_id' => $quotaId,
        'quantity' => 1,
        'unit_price' => 30000,
        'total_amount' => 30000,
        'status' => 'dibayar',
    ]);
    Order::query()->whereKey($yesterdayOrder->id)->update([
        'created_at' => now()->subDay(),
        'updated_at' => now()->subDay(),
    ]);

    $todayOrder->payments()->create([
        'midtrans_order_id' => 'MID-PEND-1',
        'snap_token' => 'snap-pend-1',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);
    $yesterdayOrder->payments()->create([
        'midtrans_order_id' => 'MID-PAID-YEST',
        'snap_token' => 'snap-paid-yest',
        'gross_amount' => 30000,
        'status' => 'berhasil',
    ]);

    SchoolRequest::query()->create([
        'user_id' => $visitor->id,
        'product_id' => $schoolProductId,
        'school_name' => 'SDN Ceria 05',
        'pic_name' => 'Ibu Rina',
        'contact_phone' => '08123456788',
        'visit_date' => '2027-05-10',
        'participant_count' => 45,
        'status' => 'ditinjau',
    ]);
    SchoolRequest::query()->create([
        'user_id' => $visitor->id,
        'product_id' => $schoolProductId,
        'school_name' => 'SMP Selesai',
        'pic_name' => 'Pak Dedi',
        'contact_phone' => '08123456787',
        'visit_date' => '2027-05-11',
        'participant_count' => 40,
        'status' => 'disetujui',
    ]);

    $this->actingAs($petugas)
        ->get(route('management.dashboard'))
        ->assertSuccessful()
        ->assertViewHas('adminMetrics', null)
        ->assertViewHas('petugasMetrics', function (array $metrics): bool {
            return $metrics['todaysOrdersCount'] === 1
                && $metrics['pendingSchoolRequestsCount'] === 1
                && $metrics['pendingPaymentsCount'] === 1;
        })
        ->assertSee('Dashboard Petugas')
        ->assertSee('Pesanan hari ini')
        ->assertSee('Pembayaran tertunda')
        ->assertSee('TNP-TODAY-1')
        ->assertDontSee('TNP-YEST-1')
        ->assertSee('SDN Ceria 05')
        ->assertDontSee('SMP Selesai')
        ->assertDontSee('Pendapatan terverifikasi')
        ->assertDontSee('Pembayaran bermasalah');
});

test('petugas dashboard renders clean empty states when there are no todays orders or pending items', function () {
    $petugas = User::factory()->create(['role' => 'petugas']);

    $this->actingAs($petugas)
        ->get(route('management.dashboard'))
        ->assertSuccessful()
        ->assertSee('Dashboard Petugas')
        ->assertSee('Tidak ada permintaan sekolah yang menunggu tindakan.')
        ->assertSee('Tidak ada pembayaran tertunda saat ini.')
        ->assertSee('Belum ada pesanan yang masuk hari ini.');
});
