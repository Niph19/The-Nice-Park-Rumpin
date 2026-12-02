<?php

namespace App\Jobs;

use App\Mail\SchoolRequestStatusMail;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendSchoolRequestStatusEmail implements ShouldQueueAfterCommit
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $notificationId) {}

    /** @return list<int> */
    public function backoff(): array
    {
        return [30, 120];
    }

    public function handle(): void
    {
        $notification = Notification::query()->with(['user', 'schoolRequest.product'])->findOrFail($this->notificationId);

        if ($notification->status !== 'antre' || ! $notification->schoolRequest) {
            return;
        }

        Mail::to($notification->user->email)->send(new SchoolRequestStatusMail($notification));

        DB::table('notifications')
            ->where('id', $notification->getKey())
            ->where('status', 'antre')
            ->update(['status' => 'terkirim', 'sent_at' => now()]);
    }

    public function failed(Throwable $exception): void
    {
        DB::table('notifications')
            ->where('id', $this->notificationId)
            ->where('status', 'antre')
            ->update(['status' => 'gagal']);

        Log::warning('School request status email delivery failed.', [
            'notification_id' => $this->notificationId,
            'exception_type' => $exception::class,
        ]);
    }
}
