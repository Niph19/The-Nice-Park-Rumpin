<?php

namespace App\Observers;

use App\Jobs\SendOrderStatusEmail;
use App\Models\Notification;
use App\Models\Order;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $notification = Notification::query()->create([
            'user_id' => $order->user_id,
            'order_id' => $order->getKey(),
            'type' => 'order_status_'.$order->status,
            'status' => 'antre',
        ]);

        SendOrderStatusEmail::dispatch($notification->getKey());
    }
}
