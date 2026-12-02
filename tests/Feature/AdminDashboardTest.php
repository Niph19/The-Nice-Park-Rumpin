<?php

use App\Models\Order;
use App\Models\SchoolRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function createDashboardProduct(string $category = 'tiket_umum', string $name = 'Tiket Umum'): int
{
    return DB::table('products')->insertGetId([
        'category' => $category,
        'name' => $name,
        'description' => 'Produk uji dashboard.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => $category === 'paket_sekolah' ? 30 : 1,
        'is_active' => true,
    ]);
}

function createDashboardQuota(string $visitDate = '2027-04-10'): int
{
    return DB::table('daily_quotas')->where('visit_date', $visitDate)->value('id')
        ?? DB::table('daily_quotas')->insertGetId([
            'visit_date' => $visitDate,
            'quota' => 200,
            'booked' => 0,
            'is_closed' => false,
            'close_reason' => null,
        ]);
}

function createDashboardOrder(User $owner, int $productId, int $quotaId, string $status, float $totalAmount): Order
{
    return Order::query()->create([
        'booking_code' => 'TNP-DASH-'.Str::ulid(),
        'user_id' => $owner->id,
        'product_id' => $productId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => $totalAmount / 2,
        'total_amount' => $totalAmount,
        'status' => $status,
    ]);
}

test('admin dashboard displays order summary, verified revenue, pending school requests, and problem payments', function () {
    $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Utama']);
    $visitor = User::factory()->create(['role' => 'pengunjung', 'name' => 'Budi Pengunjung']);

    $ticketProductId = createDashboardProduct('tiket_umum', 'Tiket Umum Reguler');
    $schoolProductId = createDashboardProduct('paket_sekolah', 'Paket Sekolah Edukasi');
    $quotaId = createDashboardQuota('2027-04-10');

    $paidOrder = createDashboardOrder($visitor, $ticketProductId, $quotaId, 'dibayar', 70000);
    $completedOrder = createDashboardOrder($visitor, $ticketProductId, $quotaId, 'selesai', 130000);
    $pendingOrder = createDashboardOrder($visitor, $ticketProductId, $quotaId, 'menunggu_pembayaran', 60000);
    $expiredOrder = createDashboardOrder($visitor, $ticketProductId, $quotaId, 'kedaluwarsa', 90000);
    $cancelledOrder = createDashboardOrder($visitor, $ticketProductId, $quotaId, 'dibatalkan', 50000);

    $paidOrder->payments()->create([
        'midtrans_order_id' => 'MID-PAID-1',
        'snap_token' => 'snap-paid-1',
        'gross_amount' => 70000,
        'status' => 'berhasil',
    ]);
    $pendingOrder->payments()->create([
        'midtrans_order_id' => 'MID-FAIL-1',
        'snap_token' => 'snap-fail-1',
        'gross_amount' => 60000,
        'status' => 'gagal',
    ]);
    $expiredOrder->payments()->create([
        'midtrans_order_id' => 'MID-LATE-1',
        'snap_token' => 'snap-late-1',
        'gross_amount' => 90000,
        'status' => 'berhasil',
    ]);
    $cancelledOrder->payments()->create([
        'midtrans_order_id' => 'MID-EXP-1',
        'snap_token' => 'snap-exp-1',
        'gross_amount' => 50000,
        'status' => 'kedaluwarsa',
    ]);

    SchoolRequest::query()->create([
        'user_id' => $visitor->id,
        'product_id' => $schoolProductId,
        'school_name' => 'SDN Harapan 01',
        'pic_name' => 'Ibu Sari',
        'contact_phone' => '08123456789',
        'visit_date' => '2027-04-15',
        'participant_count' => 40,
        'status' => 'diajukan',
    ]);
    SchoolRequest::query()->create([
        'user_id' => $visitor->id,
        'product_id' => $schoolProductId,
        'school_name' => 'SMP Nusantara 02',
        'pic_name' => 'Pak Joko',
        'contact_phone' => '08123456780',
        'visit_date' => '2027-04-16',
        'participant_count' => 50,
        'status' => 'perlu_revisi',
    ]);
    SchoolRequest::query()->create([
        'user_id' => $visitor->id,
        'product_id' => $schoolProductId,
        'school_name' => 'SMA Disetujui',
        'pic_name' => 'Pak Andi',
        'contact_phone' => '08123456781',
        'visit_date' => '2027-04-17',
        'participant_count' => 35,
        'status' => 'disetujui',
    ]);

    $response = $this->actingAs($admin)->get(route('management.dashboard'));

    $response->assertSuccessful()
        ->assertViewHas('adminMetrics', function (array $metrics): bool {
            return $metrics['totalOrders'] === 5
                && $metrics['paidOrdersCount'] === 2
                && $metrics['pendingPaymentOrdersCount'] === 1
                && $metrics['closedOrdersCount'] === 2
                && (float) $metrics['verifiedRevenue'] === 200000.0
                && $metrics['pendingSchoolRequestsCount'] === 2
                && $metrics['problemPaymentsCount'] === 3;
        })
        ->assertSee('Dashboard Admin')
        ->assertSee('Rp200.000')
        ->assertSee('SDN Harapan 01')
        ->assertSee('SMP Nusantara 02')
        ->assertDontSee('SMA Disetujui')
        ->assertSee($expiredOrder->booking_code)
        ->assertSee($pendingOrder->booking_code)
        ->assertSee($cancelledOrder->booking_code)
        ->assertSee($completedOrder->booking_code);
});

test('admin dashboard renders clean empty states when there are no operational records', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('management.dashboard'))
        ->assertSuccessful()
        ->assertSee('Rp0')
        ->assertSee('Tidak ada permintaan sekolah yang menunggu tindakan.')
        ->assertSee('Tidak ada pembayaran bermasalah saat ini.')
        ->assertSee('Belum ada pesanan yang tercatat.');
});

test('admin dashboard renders an error alert when a dashboard error is flashed', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->withSession(['error' => 'Koneksi laporan sementara terganggu.'])
        ->get(route('management.dashboard'))
        ->assertSuccessful()
        ->assertSee('Terjadi kendala saat memuat data dashboard.')
        ->assertSee('Koneksi laporan sementara terganggu.');
});

test('petugas does not receive admin dashboard metrics or admin-only links', function () {
    $petugas = User::factory()->create(['role' => 'petugas']);

    $this->actingAs($petugas)
        ->get(route('management.dashboard'))
        ->assertSuccessful()
        ->assertViewHas('adminMetrics', null)
        ->assertSee('Area Pengelola')
        ->assertSee('Tinjau permintaan sekolah')
        ->assertDontSee('Pendapatan terverifikasi')
        ->assertDontSee('Pembayaran bermasalah')
        ->assertDontSee(route('management.staff.index'));
});
