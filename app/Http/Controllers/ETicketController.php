<?php

namespace App\Http\Controllers;

use App\Models\ETicket;
use App\Services\TicketImageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ETicketController extends Controller
{
    public function download(Request $request, ETicket $ticket, TicketImageService $images): Response
    {
        $ticket = ETicket::query()
            ->with(['order.user', 'order.product', 'order.dailyQuota'])
            ->whereKey($ticket->getKey())
            ->whereHas('order', fn (Builder $query) => $query->where('user_id', $request->user()->getKey()))
            ->firstOrFail();
        $order = $ticket->order;

        abort_unless(in_array($order->status, ['dibayar', 'selesai'], true), 404);

        return response($images->generate($order, $ticket->qr_token), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="e-ticket-'.Str::slug($order->booking_code).'.png"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
