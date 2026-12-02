<?php

namespace App\Observers;

use App\Jobs\SendSchoolRequestStatusEmail;
use App\Models\Notification;
use App\Models\SchoolRequest;

class SchoolRequestObserver
{
    public function created(SchoolRequest $schoolRequest): void
    {
        $this->queueStatusEmail($schoolRequest);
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
}
