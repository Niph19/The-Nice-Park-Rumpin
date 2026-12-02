<?php

namespace App\Jobs;

use App\Mail\OrderStatusMail;
use App\Models\ETicket;
use App\Models\Notification;
use App\Services\TicketImageService;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendOrderStatusEmail implements ShouldQueueAfterCommit
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $notificationId) {}

    /** @return list<int> */
    public function backoff(): array
    {
        return [30, 120];
    }

    public function handle(TicketImageService $ticketImages): void
    {
        $notification = Notification::query()
            ->with(['user', 'order.user', 'order.product', 'order.dailyQuota', 'order.eTicket'])
            ->findOrFail($this->notificationId);

        if ($notification->status !== 'antre') {
            return;
        }

        $ticketPng = null;

        if ($notification->type === 'order_status_dibayar') {
            $ticket = $notification->order?->eTicket;

            if (! $ticket) {
                throw new \RuntimeException('The paid order has no e-ticket to attach.');
            }

            $ticketPng = $ticketImages->generate($notification->order, $ticket->qr_token);
        }

        Mail::to($notification->user->email)->send(new OrderStatusMail($notification, $ticketPng));

        DB::transaction(function () use ($notification): void {
            $updated = Notification::query()
                ->whereKey($notification->getKey())
                ->where('status', 'antre')
                ->update(['status' => 'terkirim', 'sent_at' => now()]);

            if ($updated === 1 && $notification->type === 'order_status_dibayar') {
                ETicket::query()
                    ->where('order_id', $notification->order_id)
                    ->whereNull('emailed_at')
                    ->update(['emailed_at' => now()]);
            }
        });
    }

    public function failed(Throwable $exception): void
    {
        Notification::query()
            ->whereKey($this->notificationId)
            ->where('status', 'antre')
            ->update(['status' => 'gagal']);

        Log::warning('Order status email delivery failed.', [
            'notification_id' => $this->notificationId,
            'exception_type' => $exception::class,
        ]);
    }
}
