<?php

use App\Jobs\SendOrderStatusEmail;
use App\Mail\OrderStatusMail;
use App\Models\ETicket;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\MidtransNotificationService;
use App\Services\TicketImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function createVerifiedTicketTestPayment(string $orderStatus = 'menunggu_pembayaran'): array
{
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'category' => 'tiket_umum',
        'name' => 'Tiket Umum',
        'description' => 'Tiket masuk.',
        'terms_and_conditions' => null,
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'min_quantity' => 1,
        'is_active' => true,
    ]);
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-03-01',
        'quota' => 100,
        'booked' => 2,
        'is_closed' => false,
        'close_reason' => null,
    ]);
    $order = Order::query()->create([
        'booking_code' => 'TNP-'.Str::ulid(),
        'user_id' => $user->id,
        'product_id' => $productId,
        'daily_quota_id' => $quotaId,
        'quantity' => 2,
        'unit_price' => 30000,
        'total_amount' => 60000,
        'status' => $orderStatus,
    ]);
    $payment = $order->payments()->create([
        'midtrans_order_id' => 'TNP-PAY-'.Str::ulid(),
        'snap_token' => 'test-snap-token',
        'gross_amount' => 60000,
        'status' => 'pending',
    ]);

    return [$order, $payment];
}

function verifiedTicketTestSettlement(Payment $payment): object
{
    return (object) [
        'order_id' => $payment->midtrans_order_id,
        'transaction_id' => 'midtrans-'.Str::uuid(),
        'transaction_status' => 'settlement',
        'status_code' => '200',
        'gross_amount' => '60000.00',
        'currency' => 'IDR',
        'payment_type' => 'bank_transfer',
        'fraud_status' => 'accept',
        'settlement_time' => '2026-12-02 10:01:00',
    ];
}

it('issues one unique e-ticket and queues one email after verified payment', function () {
    Queue::fake();
    [$order, $payment] = createVerifiedTicketTestPayment();
    $service = app(MidtransNotificationService::class);

    expect($service->applyVerifiedStatus($payment, verifiedTicketTestSettlement($payment)))->toBeTrue();

    $ticket = ETicket::query()->sole();
    expect($ticket->order_id)->toBe($order->id)
        ->and(strlen($ticket->qr_token))->toBe(64)
        ->and($ticket->status)->toBe('belum_dipakai')
        ->and($ticket->image_path)->toBeNull();
    $this->assertDatabaseHas('notifications', [
        'order_id' => $order->id,
        'type' => 'order_status_dibayar',
        'status' => 'antre',
    ]);
    Queue::assertPushedTimes(SendOrderStatusEmail::class, 1);

    $service->applyVerifiedStatus($payment->fresh(), verifiedTicketTestSettlement($payment));

    $this->assertDatabaseCount('e_tickets', 1);
    $this->assertDatabaseCount('notifications', 1);
    Queue::assertPushedTimes(SendOrderStatusEmail::class, 1);
});

it('does not issue a ticket when payment settles after the order expired', function () {
    Queue::fake();
    [$order, $payment] = createVerifiedTicketTestPayment('kedaluwarsa');

    app(MidtransNotificationService::class)->applyVerifiedStatus($payment, verifiedTicketTestSettlement($payment));

    expect($payment->fresh()->status)->toBe('berhasil')
        ->and($order->fresh()->status)->toBe('kedaluwarsa')
        ->and(ETicket::query()->count())->toBe(0)
        ->and(Notification::query()->count())->toBe(0);
    Queue::assertNothingPushed();
});

it('sends the queued payment email with a PNG and records successful delivery', function () {
    Queue::fake();
    Mail::fake();
    [$order, $payment] = createVerifiedTicketTestPayment();
    app(MidtransNotificationService::class)->applyVerifiedStatus($payment, verifiedTicketTestSettlement($payment));
    $notification = Notification::query()->sole();

    (new SendOrderStatusEmail($notification->id))->handle(app(TicketImageService::class));

    Mail::assertSent(OrderStatusMail::class, fn (OrderStatusMail $mail): bool => $mail->hasTo($order->user->email)
        && count($mail->attachments()) === 1
        && str_starts_with($mail->ticketPng ?? '', "\x89PNG\r\n\x1a\n"));
    expect($notification->fresh()->status)->toBe('terkirim')
        ->and($notification->fresh()->sent_at)->not->toBeNull()
        ->and(ETicket::query()->sole()->emailed_at)->not->toBeNull();
});

it('records a status email as failed after queue delivery exhausts retries', function () {
    Queue::fake();
    [$order, $payment] = createVerifiedTicketTestPayment();
    $order->update(['status' => 'kedaluwarsa']);
    $notification = Notification::query()->sole();

    expect($notification->type)->toBe('order_status_kedaluwarsa');
    Queue::assertPushedTimes(SendOrderStatusEmail::class, 1);

    (new SendOrderStatusEmail($notification->id))->failed(new RuntimeException('Mail transport unavailable.'));

    expect($notification->fresh()->status)->toBe('gagal');
});
