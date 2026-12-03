<?php

use App\Jobs\SendSchoolRequestStatusEmail;
use App\Models\Order;
use App\Models\SchoolRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function sprintFourProduct(string $category, array $attributes = []): int
{
    return DB::table('products')->insertGetId(array_merge([
        'category' => $category,
        'name' => match ($category) {
            'paket_rombongan' => 'Paket Rombongan',
            'paket_sekolah' => 'Paket Sekolah',
            default => 'Tiket Umum',
        },
        'description' => 'Paket untuk pengunjung.',
        'terms_and_conditions' => null,
        'price_weekday' => $category === 'paket_rombongan' ? 25000 : 20000,
        'price_holiday' => $category === 'paket_rombongan' ? 30000 : 25000,
        'min_quantity' => $category === 'paket_rombongan' ? 10 : 30,
        'is_active' => true,
    ], $attributes));
}

function sprintFourQuota(string $date, int $quota = 100, int $booked = 0): int
{
    return DB::table('daily_quotas')->insertGetId([
        'visit_date' => $date,
        'quota' => $quota,
        'booked' => $booked,
        'is_closed' => false,
        'close_reason' => null,
    ]);
}

function sprintFourOrder(User $owner, int $productId, int $quotaId, array $attributes = []): Order
{
    $order = Order::query()->create(array_merge([
        'booking_code' => 'TNP-S4-'.Str::ulid(),
        'user_id' => $owner->id,
        'product_id' => $productId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => 25000,
        'total_amount' => 50000,
        'status' => 'menunggu_pembayaran',
    ], $attributes));

    $order->statusLogs()->create(['status' => $order->status]);

    return $order;
}

function sprintFourSchoolRequest(User $owner, int $productId, array $attributes = []): int
{
    $requestId = DB::table('school_requests')->insertGetId(array_merge([
        'user_id' => $owner->id,
        'product_id' => $productId,
        'school_name' => 'SMP Contoh',
        'pic_name' => 'Budi',
        'contact_phone' => '081234567890',
        'visit_date' => '2027-03-01',
        'participant_count' => 30,
        'status' => 'diajukan',
        'created_at' => now(),
        'updated_at' => now(),
    ], $attributes));
    DB::table('school_request_logs')->insert([
        'school_request_id' => $requestId,
        'changed_by' => $owner->id,
        'status' => $attributes['status'] ?? 'diajukan',
        'note' => null,
        'created_at' => now(),
    ]);

    return $requestId;
}

it('creates a group order from its configured per-participant price and shared quota', function () {
    $this->travelTo(now()->setDate(2027, 1, 4));
    $owner = User::factory()->create();
    $groupProductId = sprintFourProduct('paket_rombongan');
    $generalProductId = sprintFourProduct('tiket_umum', [
        'name' => 'Tiket Umum',
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
    ]);
    $quotaId = sprintFourQuota('2027-01-05', 100, 10);
    sprintFourOrder($owner, $generalProductId, $quotaId, [
        'quantity' => 10,
        'unit_price' => 30000,
        'total_amount' => 300000,
    ]);

    $this->actingAs($owner)->get(route('orders.create', [
        'product_id' => $groupProductId,
        'visit_date' => '2027-01-05',
    ]))->assertOk()->assertSee('Paket Rombongan')->assertSee('Rp25.000');

    $this->actingAs($owner)->post(route('orders.store'), [
        'product_id' => $groupProductId,
        'visit_date' => '2027-01-05',
        'quantity' => 10,
        'unit_price' => 1,
        'total_amount' => 1,
    ])->assertRedirect();

    $order = Order::query()->where('product_id', $groupProductId)->sole();
    expect((float) $order->unit_price)->toBe(25000.0)
        ->and((float) $order->total_amount)->toBe(250000.0);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 20]);
});

it('uses the stored holiday price and rejects group orders below the package minimum', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));
    $owner = User::factory()->create();
    $productId = sprintFourProduct('paket_rombongan');
    $quotaId = sprintFourQuota('2027-01-02');

    $this->actingAs($owner)->post(route('orders.store'), [
        'product_id' => $productId,
        'visit_date' => '2027-01-02',
        'quantity' => 9,
    ])->assertSessionHasErrors('quantity');
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);

    $this->actingAs($owner)->post(route('orders.store'), [
        'product_id' => $productId,
        'visit_date' => '2027-01-02',
        'quantity' => 10,
    ])->assertRedirect();

    $order = Order::query()->sole();
    expect((float) $order->unit_price)->toBe(30000.0)
        ->and((float) $order->total_amount)->toBe(300000.0);
});

it('cancels an unpaid owned order and releases its quota only once', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $productId = sprintFourProduct('tiket_umum');
    $quotaId = sprintFourQuota('2027-03-01', 100, 2);
    $order = sprintFourOrder($owner, $productId, $quotaId);

    $this->actingAs($owner)->post(route('orders.cancel', $order))->assertRedirect();
    $this->actingAs($owner)->post(route('orders.cancel', $order));

    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibatalkan']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);
    $this->assertDatabaseCount('order_status_logs', 2);
});

it('prevents another visitor, an active payment and a paid order from being cancelled', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $otherVisitor = User::factory()->create();
    $productId = sprintFourProduct('tiket_umum');
    $quotaId = sprintFourQuota('2027-03-01', 100, 4);
    $order = sprintFourOrder($owner, $productId, $quotaId);
    $paidOrder = sprintFourOrder($owner, $productId, $quotaId, [
        'status' => 'dibayar',
        'booking_code' => 'TNP-S4-PAID',
    ]);
    $order->payments()->create([
        'midtrans_order_id' => 'TNP-PAY-S4-PENDING',
        'snap_token' => 's4-pending-token',
        'gross_amount' => $order->total_amount,
        'status' => 'pending',
    ]);

    $this->actingAs($otherVisitor)->post(route('orders.cancel', $order))->assertNotFound();
    $this->actingAs($owner)->post(route('orders.cancel', $order))->assertConflict();
    $this->actingAs($owner)->get(route('orders.show', $order))->assertDontSee('Batalkan pesanan');
    $this->actingAs($owner)->post(route('orders.cancel', $paidOrder))->assertConflict();

    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
    $this->assertDatabaseHas('orders', ['id' => $paidOrder->id, 'status' => 'dibayar']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 4]);
});

it('submits a school request without reserving quota and queues its status email', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $productId = sprintFourProduct('paket_sekolah');
    $quotaId = sprintFourQuota('2027-03-01');

    $this->actingAs($owner)->post(route('school-requests.store'), [
        'school_name' => 'SMP Contoh',
        'pic_name' => 'Budi',
        'contact_phone' => '081234567890',
        'product_id' => $productId,
        'visit_date' => '2027-03-01',
        'participant_count' => 30,
    ])->assertRedirect(route('school-requests.index'));

    $request = DB::table('school_requests')->sole();
    expect($request->status)->toBe('diajukan')
        ->and((int) $request->participant_count)->toBe(30);
    $this->assertDatabaseHas('school_request_logs', [
        'school_request_id' => $request->id,
        'changed_by' => $owner->id,
        'status' => 'diajukan',
    ]);
    $this->assertDatabaseHas('notifications', [
        'user_id' => $owner->id,
        'school_request_id' => $request->id,
        'type' => 'school_request_status_diajukan',
        'status' => 'antre',
    ]);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);
    Queue::assertPushed(SendSchoolRequestStatusEmail::class);

    SchoolRequest::query()->findOrFail($request->id)->update(['status' => 'ditinjau']);

    $this->assertDatabaseHas('notifications', [
        'user_id' => $owner->id,
        'school_request_id' => $request->id,
        'type' => 'school_request_status_ditinjau',
        'status' => 'antre',
    ]);
    Queue::assertPushedTimes(SendSchoolRequestStatusEmail::class, 2);
});

it('validates the school package minimum, active category, required fields, and future date', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));
    $owner = User::factory()->create();
    $productId = sprintFourProduct('paket_sekolah');
    $inactiveProductId = sprintFourProduct('paket_sekolah', [
        'name' => 'Paket Nonaktif',
        'is_active' => false,
    ]);
    $groupProductId = sprintFourProduct('paket_rombongan');

    $this->actingAs($owner)->post(route('school-requests.store'), [
        'school_name' => '',
        'pic_name' => 'Budi',
        'contact_phone' => '081234567890',
        'product_id' => $productId,
        'visit_date' => '2026-12-31',
        'participant_count' => 29,
    ])->assertSessionHasErrors(['school_name', 'visit_date', 'participant_count']);

    $this->actingAs($owner)->post(route('school-requests.store'), [
        'school_name' => 'SMP Contoh',
        'pic_name' => 'Budi',
        'contact_phone' => '123',
        'product_id' => $productId,
        'visit_date' => '2027-01-02',
        'participant_count' => 30,
    ])->assertSessionHasErrors('contact_phone');

    foreach ([$inactiveProductId, $groupProductId] as $invalidProductId) {
        $this->actingAs($owner)->post(route('school-requests.store'), [
            'school_name' => 'SMP Contoh',
            'pic_name' => 'Budi',
            'contact_phone' => '081234567890',
            'product_id' => $invalidProductId,
            'visit_date' => '2027-01-02',
            'participant_count' => 30,
        ])->assertSessionHasErrors('product_id');
    }

    $this->assertDatabaseCount('school_requests', 0);
});

it('shows only the applicant school requests and allows only their owner to cancel', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $otherVisitor = User::factory()->create();
    $productId = sprintFourProduct('paket_sekolah');
    $quotaId = sprintFourQuota('2027-03-01', 100, 0);
    $requestId = sprintFourSchoolRequest($owner, $productId, ['visit_date' => '2027-01-05']);
    $otherRequestId = sprintFourSchoolRequest($otherVisitor, $productId, [
        'school_name' => 'Sekolah Lain',
    ]);

    $this->actingAs($owner)->get(route('school-requests.index'))
        ->assertOk()
        ->assertSee('SMP Contoh')
        ->assertDontSee('Sekolah Lain')
        ->assertSee('Diajukan');

    $this->actingAs($otherVisitor)->post(route('school-requests.cancel', $requestId))->assertNotFound();
    $this->actingAs($owner)->post(route('school-requests.cancel', $requestId))->assertRedirect();

    $this->assertDatabaseHas('school_requests', ['id' => $requestId, 'status' => 'dibatalkan']);
    $this->assertDatabaseHas('school_requests', ['id' => $otherRequestId, 'status' => 'diajukan']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);
});

it('lets only the owner edit a request after revision and resubmits it for review', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $reviewer = User::factory()->create(['role' => 'petugas']);
    $productId = sprintFourProduct('paket_sekolah');
    $requestId = sprintFourSchoolRequest($owner, $productId, ['status' => 'perlu_revisi']);
    DB::table('school_request_logs')->insert([
        'school_request_id' => $requestId,
        'changed_by' => $reviewer->id,
        'status' => 'perlu_revisi',
        'note' => 'Mohon perbaiki jumlah peserta.',
        'created_at' => now(),
    ]);

    $this->actingAs($owner)->get(route('school-requests.edit', $requestId))
        ->assertOk()
        ->assertSee('Mohon perbaiki jumlah peserta.');

    $this->actingAs(User::factory()->create())->get(route('school-requests.edit', $requestId))->assertNotFound();

    $this->actingAs($owner)->put(route('school-requests.update', $requestId), [
        'school_name' => 'SMP Contoh Baru',
        'pic_name' => 'Siti',
        'contact_phone' => '081234567891',
        'product_id' => $productId,
        'visit_date' => '2027-04-01',
        'participant_count' => 35,
    ])->assertRedirect(route('school-requests.index'));

    $this->assertDatabaseHas('school_requests', [
        'id' => $requestId,
        'school_name' => 'SMP Contoh Baru',
        'pic_name' => 'Siti',
        'participant_count' => 35,
        'status' => 'diajukan',
    ]);
    $this->assertDatabaseHas('school_request_logs', [
        'school_request_id' => $requestId,
        'changed_by' => $owner->id,
        'status' => 'diajukan',
        'note' => 'Permintaan diperbarui dan dikirim ulang oleh pemohon.',
    ]);
    $this->actingAs($owner)->get(route('school-requests.index'))->assertSee('Mohon perbaiki jumlah peserta.');
    Queue::assertPushed(SendSchoolRequestStatusEmail::class);
});

it('does not resubmit a revised request with invalid fields', function () {
    $owner = User::factory()->create();
    $productId = sprintFourProduct('paket_sekolah');
    $requestId = sprintFourSchoolRequest($owner, $productId, ['status' => 'perlu_revisi']);

    $this->actingAs($owner)->put(route('school-requests.update', $requestId), [
        'school_name' => 'SMP Contoh',
        'pic_name' => 'Budi',
        'contact_phone' => '081234567890',
        'product_id' => $productId,
        'visit_date' => '2026-01-01',
        'participant_count' => 29,
    ])->assertSessionHasErrors(['visit_date', 'participant_count']);

    $this->assertDatabaseHas('school_requests', ['id' => $requestId, 'status' => 'perlu_revisi']);
    $this->assertDatabaseCount('school_request_logs', 1);
});

it('restricts the school request review inbox to management roles', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $productId = sprintFourProduct('paket_sekolah');
    sprintFourSchoolRequest($owner, $productId);

    $this->actingAs(User::factory()->create())->get(route('management.school-requests.index'))->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => 'petugas']))
        ->get(route('management.school-requests.index'))->assertOk()->assertSee('SMP Contoh');
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get(route('management.school-requests.index'))->assertOk();
});

it('records the reviewer, status, note, and applicant notification', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $reviewer = User::factory()->create(['role' => 'petugas']);
    $productId = sprintFourProduct('paket_sekolah');
    $requestId = sprintFourSchoolRequest($owner, $productId, ['status' => 'ditinjau', 'visit_date' => '2027-01-05']);

    $this->actingAs($reviewer)->get(route('management.school-requests.show', $requestId))
        ->assertOk()->assertSee('Setujui dan buat order')->assertSee('Minta revisi')->assertSee('Tolak permintaan');

    $this->actingAs($reviewer)->post(route('management.school-requests.review', $requestId), [
        'status' => 'perlu_revisi',
        'note' => 'Cantumkan jumlah kelas yang akan berkunjung.',
    ])->assertRedirect(route('management.school-requests.show', $requestId));

    $this->assertDatabaseHas('school_requests', ['id' => $requestId, 'status' => 'perlu_revisi']);
    $this->assertDatabaseHas('school_request_logs', [
        'school_request_id' => $requestId,
        'changed_by' => $reviewer->id,
        'status' => 'perlu_revisi',
        'note' => 'Cantumkan jumlah kelas yang akan berkunjung.',
    ]);
    $this->assertDatabaseHas('notifications', [
        'user_id' => $owner->id,
        'school_request_id' => $requestId,
        'type' => 'school_request_status_perlu_revisi',
        'status' => 'antre',
    ]);
    $this->actingAs($owner)->get(route('school-requests.index'))
        ->assertOk()->assertSee('Cantumkan jumlah kelas yang akan berkunjung.');
    Queue::assertPushed(SendSchoolRequestStatusEmail::class);
});

it('requires a note for rejection and revision and keeps approval within the review flow', function () {
    Queue::fake();
    $reviewer = User::factory()->create(['role' => 'petugas']);
    $owner = User::factory()->create();
    $productId = sprintFourProduct('paket_sekolah');
    $requestId = sprintFourSchoolRequest($owner, $productId, ['status' => 'ditinjau', 'visit_date' => '2027-01-05']);

    foreach (['perlu_revisi', 'ditolak'] as $status) {
        $this->actingAs($reviewer)->post(route('management.school-requests.review', $requestId), [
            'status' => $status,
        ])->assertSessionHasErrors('note');
    }

    $this->actingAs($reviewer)->post(route('management.school-requests.review', $requestId), [
        'status' => 'approved',
    ])->assertSessionHasErrors('status');

    $this->assertDatabaseHas('school_requests', ['id' => $requestId, 'status' => 'ditinjau']);
    $this->assertDatabaseCount('school_request_logs', 1);
});

it('requires a request to be under review before approval', function () {
    Queue::fake();
    $this->travelTo(now()->setDate(2027, 1, 4));
    $owner = User::factory()->create();
    $reviewer = User::factory()->create(['role' => 'petugas']);
    $productId = sprintFourProduct('paket_sekolah');
    $quotaId = sprintFourQuota('2027-01-05', 100, 0);
    $requestId = sprintFourSchoolRequest($owner, $productId, ['visit_date' => '2027-01-05']);

    $this->actingAs($reviewer)->post(route('management.school-requests.review', $requestId), [
        'status' => 'disetujui',
    ])->assertConflict();

    $this->assertDatabaseHas('school_requests', ['id' => $requestId, 'status' => 'diajukan']);
    $this->assertDatabaseMissing('orders', ['school_request_id' => $requestId]);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);
});

it('approves a school request with its order and quota reservation in one operation', function () {
    Queue::fake();
    $this->travelTo(now()->setDate(2027, 1, 4));
    $owner = User::factory()->create();
    $reviewer = User::factory()->create(['role' => 'admin']);
    $productId = sprintFourProduct('paket_sekolah');
    $quotaId = sprintFourQuota('2027-01-05', 100, 0);
    $requestId = sprintFourSchoolRequest($owner, $productId, ['status' => 'ditinjau', 'visit_date' => '2027-01-05']);

    $this->actingAs($reviewer)->post(route('management.school-requests.review', $requestId), [
        'status' => 'disetujui',
        'note' => 'Disetujui.',
    ])->assertRedirect(route('management.school-requests.show', $requestId));

    $order = Order::query()->sole();
    expect($order->school_request_id)->toBe($requestId)
        ->and($order->status)->toBe('menunggu_pembayaran')
        ->and($order->expires_at->timestamp)->toBe($order->created_at->copy()->addHours(24)->timestamp)
        ->and((int) $order->quantity)->toBe(30)
        ->and((float) $order->unit_price)->toBe(20000.0)
        ->and((float) $order->total_amount)->toBe(600000.0);
    $this->assertDatabaseHas('school_requests', ['id' => $requestId, 'status' => 'disetujui']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 30]);
    $this->assertDatabaseHas('order_status_logs', ['order_id' => $order->id, 'status' => 'menunggu_pembayaran']);
    $this->assertDatabaseHas('school_request_logs', [
        'school_request_id' => $requestId,
        'changed_by' => $reviewer->id,
        'status' => 'disetujui',
        'note' => 'Disetujui.',
    ]);

    $this->actingAs($reviewer)->post(route('management.school-requests.review', $requestId), [
        'status' => 'disetujui',
    ])->assertConflict();
    expect(Order::query()->count())->toBe(1);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 30]);
});

it('keeps a school request under review when the visit date has no remaining quota', function () {
    Queue::fake();
    $this->travelTo(now()->setDate(2027, 1, 4));
    $owner = User::factory()->create();
    $reviewer = User::factory()->create(['role' => 'petugas']);
    $productId = sprintFourProduct('paket_sekolah');
    $quotaId = sprintFourQuota('2027-01-05', 30, 1);
    $requestId = sprintFourSchoolRequest($owner, $productId, ['status' => 'ditinjau', 'visit_date' => '2027-01-05']);

    $this->actingAs($reviewer)->post(route('management.school-requests.review', $requestId), [
        'status' => 'disetujui',
    ])->assertSessionHasErrors('visit_date');

    $this->assertDatabaseHas('school_requests', ['id' => $requestId, 'status' => 'ditinjau']);
    $this->assertDatabaseMissing('orders', ['school_request_id' => $requestId]);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 1]);
});

it('shows a rejection reason to the applicant and prevents editing a rejected request', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $reviewer = User::factory()->create(['role' => 'petugas']);
    $productId = sprintFourProduct('paket_sekolah');
    $requestId = sprintFourSchoolRequest($owner, $productId, ['status' => 'ditinjau']);

    $this->actingAs($reviewer)->post(route('management.school-requests.review', $requestId), [
        'status' => 'ditolak',
        'note' => 'Tanggal kunjungan tidak dapat dilayani.',
    ])->assertRedirect(route('management.school-requests.show', $requestId));

    $this->actingAs($owner)->get(route('school-requests.index'))
        ->assertOk()->assertSee('Tanggal kunjungan tidak dapat dilayani.')->assertDontSee('Perbaiki dan kirim ulang');
    $this->actingAs($owner)->get(route('school-requests.edit', $requestId))->assertNotFound();
    $this->assertDatabaseHas('school_request_logs', [
        'school_request_id' => $requestId,
        'changed_by' => $reviewer->id,
        'status' => 'ditolak',
        'note' => 'Tanggal kunjungan tidak dapat dilayani.',
    ]);
    Queue::assertPushed(SendSchoolRequestStatusEmail::class);
});

it('cancels a visitor unpaid school order and its approved request together', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $productId = sprintFourProduct('paket_sekolah');
    $quotaId = sprintFourQuota('2027-03-01', 100, 30);
    $requestId = sprintFourSchoolRequest($owner, $productId, ['status' => 'disetujui']);
    $order = sprintFourOrder($owner, $productId, $quotaId, [
        'booking_code' => 'TNP-S4-SCHOOL-CANCEL',
        'school_request_id' => $requestId,
        'quantity' => 30,
        'unit_price' => 20000,
        'total_amount' => 600000,
    ]);

    $this->actingAs($owner)->post(route('school-requests.cancel', $requestId))->assertRedirect(route('school-requests.index'));

    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'dibatalkan']);
    $this->assertDatabaseHas('school_requests', ['id' => $requestId, 'status' => 'dibatalkan']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);
    $this->assertDatabaseHas('school_request_logs', ['school_request_id' => $requestId, 'status' => 'dibatalkan']);
});
