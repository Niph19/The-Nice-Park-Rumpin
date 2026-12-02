<?php

namespace App\Observers;

use App\Jobs\SendNewSchoolRequestNotification;
use App\Jobs\SendSchoolRequestStatusEmail;
use App\Models\Notification;
use App\Models\SchoolRequest;
use App\Models\User;

class SchoolRequestObserver
{
    public function created(SchoolRequest $schoolRequest): void
    {
        $this->queueStatusEmail($schoolRequest);
        $this->notifyPetugas($schoolRequest);
    }

    public function updated(SchoolRequest $schoolRequest): void
    {
        if ($schoolRequest->wasChanged('status')) {
            $this->queueStatusEmail($schoolRequest);
        }
    }

    private function queueStatusEmail(SchoolRequest $schoolRequest): void
    {
        $notification = Notification::query()->create([
            'user_id' => $schoolRequest->user_id,
            'school_request_id' => $schoolRequest->getKey(),
            'type' => 'school_request_status_'.$schoolRequest->status,
            'status' => 'antre',
        ]);

        SendSchoolRequestStatusEmail::dispatch($notification->getKey());
    }

    private function notifyPetugas(SchoolRequest $schoolRequest): void
    {
        User::query()
            ->where('role', 'petugas')
            ->where('is_active', true)
            ->each(function (User $petugas) use ($schoolRequest): void {
                $notification = Notification::query()->create([
                    'user_id' => $petugas->getKey(),
                    'school_request_id' => $schoolRequest->getKey(),
                    'type' => 'school_request_new',
                    'status' => 'antre',
                ]);

                SendNewSchoolRequestNotification::dispatch($notification->getKey());
            });
    }
}
