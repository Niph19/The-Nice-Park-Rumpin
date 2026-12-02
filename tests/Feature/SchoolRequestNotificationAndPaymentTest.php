<?php

use App\Jobs\SendNewSchoolRequestNotification;
use App\Jobs\SendSchoolRequestStatusEmail;
use App\Mail\NewSchoolRequestMail;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use App\Services\MidtransNotificationService;
use App\Services\MidtransSnapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function createSchoolPaymentFixture(User $owner, string $requestStatus): Order
{
    $productId = DB::table('products')->insertGetId([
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
        'visit_date' => '2027-05-03',
        'quota' => 100,
        'booked' => 30,
        'is_closed' => false,
        'close_reason' => null,
    ]);
    $requestId = DB::table('school_requests')->insertGetId([
        'user_id' => $owner->id,
        'product_id' => $productId,
        'school_name' => 'SMP Sekolah',
        'pic_name' => 'Nadia',
        'contact_phone' => '081234567890',
        'visit_date' => '2027-05-03',
        'participant_count' => 30,
        'status' => $requestStatus,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $order = Order::query()->create([
        'booking_code' => 'TNP-SCH-'.Str::ulid(),
        'user_id' => $owner->id,
        'product_id' => $productId,
        'daily_quota_id' => $quotaId,
        'school_request_id' => $requestId,
        'quantity' => 30,
        'unit_price' => 20000,
        'total_amount' => 600000,
        'status' => 'menunggu_pembayaran',
        'expires_at' => $requestStatus === 'disetujui' ? now()->addHours(24) : null,
    ]);
    $order->statusLogs()->create(['status' => $order->status]);

    return $order;
}

function createSchoolRequestFormProduct(): int
{
    return DB::table('products')->insertGetId([
        'category' => 'paket_sekolah',
        'name' => 'Paket Sekolah',
        'description' => 'Paket sekolah.',
        'terms_and_conditions' => null,
        'price_weekday' => 20000,
        'price_holiday' => 25000,
        'min_quantity' => 30,
        'is_active' => true,
    ]);
}

it('notifies every active petugas when a school request is submitted', function () {
    Queue::fake();
    $visitor = User::factory()->create();
    $activeStaff = User::factory()->create(['role' => 'petugas']);
    $secondActiveStaff = User::factory()->create(['role' => 'petugas']);
    $admin = User::factory()->create(['role' => 'admin']);
    $inactiveStaff = User::factory()->create(['role' => 'petugas', 'is_active' => false]);
    $productId = createSchoolRequestFormProduct();

    $this->actingAs($visitor)->post(route('school-requests.store'), [
        'school_name' => 'SMP Contoh',
        'pic_name' => 'Nadia',
        'contact_phone' => '081234567890',
        'product_id' => $productId,
        'visit_date' => '2027-05-03',
        'participant_count' => 30,
    ])->assertRedirect(route('school-requests.index'));

    $requestId = DB::table('school_requests')->value('id');
    foreach ([$activeStaff, $secondActiveStaff] as $staff) {
        $this->assertDatabaseHas('notifications', [
            'user_id' => $staff->id,
            'school_request_id' => $requestId,
            'type' => 'school_request_new',
            'status' => 'antre',
        ]);
    }
    $this->assertDatabaseMissing('notifications', [
        'user_id' => $admin->id,
        'type' => 'school_request_new',
    ]);
    $this->assertDatabaseMissing('notifications', [
        'user_id' => $inactiveStaff->id,
        'type' => 'school_request_new',
    ]);
    Queue::assertPushed(SendNewSchoolRequestNotification::class, 2);
    Queue::assertPushed(SendSchoolRequestStatusEmail::class, 1);
});

it('sends the new-request email and records delivery status', function () {
    Mail::fake();
    $visitor = User::factory()->create();
    $staff = User::factory()->create(['role' => 'petugas']);
    $productId = createSchoolRequestFormProduct();
    $requestId = DB::table('school_requests')->insertGetId([
        'user_id' => $visitor->id,
        'product_id' => $productId,
        'school_name' => 'SMP Contoh',
        'pic_name' => 'Nadia',
        'contact_phone' => '081234567890',
        'visit_date' => '2027-05-03',
        'participant_count' => 30,
        'status' => 'diajukan',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $notification = Notification::query()->create([
        'user_id' => $staff->id,
        'school_request_id' => $requestId,
        'type' => 'school_request_new',
        'status' => 'antre',
    ]);

    (new SendNewSchoolRequestNotification($notification->getKey()))->handle();

    Mail::assertSent(NewSchoolRequestMail::class, fn (NewSchoolRequestMail $mail): bool => $mail->hasTo($staff->email)
        && $mail->notification->schoolRequest->school_name === 'SMP Contoh');
    $this->assertDatabaseHas('notifications', [
        'id' => $notification->getKey(),
        'status' => 'terkirim',
    ]);
});

it('blocks direct payment and hides the payment action for an unapproved school request', function () {
    $owner = User::factory()->create();
    $order = createSchoolPaymentFixture($owner, 'ditinjau');
    config([
        'services.midtrans.server_key' => 'test-server-key',
        'services.midtrans.client_key' => 'test-client-key',
    ]);
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldNotReceive('createTransaction');
    $this->app->instance(MidtransSnapService::class, $snap);

    $this->actingAs($owner)->get(route('orders.show', $order))
        ->assertOk()
        ->assertDontSee('Lanjutkan pembayaran');
    $this->actingAs($owner)->post(route('orders.payments.store', $order))->assertConflict();
    $this->assertDatabaseCount('payments', 0);
});

it('lets the owner continue to payment after the linked school request is approved', function () {
    $owner = User::factory()->create();
    $order = createSchoolPaymentFixture($owner, 'disetujui');
    $approvalDeadline = $order->expires_at->timestamp;
    $expectedApprovalTime = $order->created_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s O');
    config([
        'services.midtrans.server_key' => 'test-server-key',
        'services.midtrans.client_key' => 'test-client-key',
    ]);
    $snap = Mockery::mock(MidtransSnapService::class);
    $snap->shouldReceive('createTransaction')
        ->once()
        ->with(Mockery::on(fn (array $payload): bool => $payload['expiry'] === [
            'start_time' => $expectedApprovalTime,
            'duration' => 24,
            'unit' => 'hours',
        ] && $payload['page_expiry'] === ['duration' => 1440, 'unit' => 'minutes']))
        ->andReturn((object) ['token' => 'school-snap-token']);
    $this->app->instance(MidtransSnapService::class, $snap);

    $this->actingAs($owner)->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('Lanjutkan pembayaran');
    $this->actingAs($owner)->post(route('orders.payments.store', $order))
        ->assertRedirect(route('payments.show', $order->payments()->firstOrFail()));
    expect($order->fresh()->expires_at->timestamp)->toBe($approvalDeadline);
});

it('expires an approved school order with no payment attempt and returns its quota once', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $order = createSchoolPaymentFixture($owner, 'disetujui');
    $quotaId = $order->daily_quota_id;
    $order->update(['expires_at' => now()->subSecond()]);
    $midtrans = Mockery::mock(MidtransSnapService::class);
    $midtrans->shouldNotReceive('transactionStatus');
    $this->app->instance(MidtransSnapService::class, $midtrans);

    $this->artisan('orders:expire-unpaid')->assertExitCode(0);
    $this->artisan('orders:expire-unpaid')->assertExitCode(0);

    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('school_requests', ['id' => $order->school_request_id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('school_request_logs', [
        'school_request_id' => $order->school_request_id,
        'changed_by' => null,
        'status' => 'kedaluwarsa',
    ]);
    $this->assertDatabaseHas('daily_quotas', ['id' => $quotaId, 'booked' => 0]);
    $this->assertDatabaseCount('order_status_logs', 2);
    Queue::assertPushed(SendSchoolRequestStatusEmail::class);

    $this->actingAs(User::factory()->create(['role' => 'petugas']))
        ->get(route('management.school-requests.show', $order->school_request_id))
        ->assertOk()
        ->assertSee('Sistem');
});

it('keeps an approved school request reserved when a payment attempt expires before the approval deadline', function () {
    $owner = User::factory()->create();
    $order = createSchoolPaymentFixture($owner, 'disetujui');
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-SCHOOL-EXPIRED-ATTEMPT',
        'snap_token' => 'school-snap-token',
        'gross_amount' => 600000,
        'status' => 'pending',
    ]);
    $verified = (object) [
        'order_id' => $payment->midtrans_order_id,
        'transaction_id' => 'midtrans-school-transaction',
        'transaction_status' => 'expire',
        'status_code' => '202',
        'gross_amount' => '600000.00',
        'currency' => 'IDR',
        'payment_type' => 'qris',
    ];

    expect(app(MidtransNotificationService::class)->applyVerifiedStatus($payment, $verified))->toBeTrue();
    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pembayaran']);
    $this->assertDatabaseHas('school_requests', ['id' => $order->school_request_id, 'status' => 'disetujui']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $order->daily_quota_id, 'booked' => 30]);
});

it('expires the linked school request when Midtrans confirms expiry at the approval deadline', function () {
    Queue::fake();
    $owner = User::factory()->create();
    $order = createSchoolPaymentFixture($owner, 'disetujui');
    $order->update(['expires_at' => now()->subSecond()]);
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-SCHOOL-DEADLINE',
        'snap_token' => 'school-snap-token',
        'gross_amount' => 600000,
        'status' => 'pending',
    ]);
    $verified = (object) [
        'order_id' => $payment->midtrans_order_id,
        'transaction_id' => 'midtrans-school-deadline',
        'transaction_status' => 'expire',
        'status_code' => '202',
        'gross_amount' => '600000.00',
        'currency' => 'IDR',
        'payment_type' => 'bank_transfer',
    ];

    expect(app(MidtransNotificationService::class)->applyVerifiedStatus($payment, $verified))->toBeTrue();
    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('school_requests', ['id' => $order->school_request_id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('school_request_logs', [
        'school_request_id' => $order->school_request_id,
        'changed_by' => null,
        'status' => 'kedaluwarsa',
    ]);
    $this->assertDatabaseHas('daily_quotas', ['id' => $order->daily_quota_id, 'booked' => 0]);
    Queue::assertPushed(SendSchoolRequestStatusEmail::class);
});

it('keeps a school order expired when payment success arrives after its approval deadline', function () {
    $owner = User::factory()->create();
    $order = createSchoolPaymentFixture($owner, 'disetujui');
    $order->update(['expires_at' => now()->subSecond()]);
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-SCHOOL-LATE-SETTLEMENT',
        'snap_token' => 'school-snap-token',
        'gross_amount' => 600000,
        'status' => 'pending',
    ]);
    $verified = (object) [
        'order_id' => $payment->midtrans_order_id,
        'transaction_id' => 'midtrans-school-late-settlement',
        'transaction_status' => 'settlement',
        'status_code' => '200',
        'settlement_time' => now()->addSecond()->timezone('Asia/Jakarta')->toDateTimeString(),
        'gross_amount' => '600000.00',
        'currency' => 'IDR',
        'payment_type' => 'bank_transfer',
    ];

    expect(app(MidtransNotificationService::class)->applyVerifiedStatus($payment, $verified))->toBeTrue();
    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'berhasil']);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('school_requests', ['id' => $order->school_request_id, 'status' => 'kedaluwarsa']);
    $this->assertDatabaseHas('daily_quotas', ['id' => $order->daily_quota_id, 'booked' => 0]);
    $this->assertDatabaseMissing('e_tickets', ['order_id' => $order->id]);
});
