<?php

namespace App\Http\Controllers;

use App\Models\ETicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ManagementETicketController extends Controller
{
    public function create(): View
    {
        return view('management.tickets.validate');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'qr_token' => ['required', 'string', 'max:255'],
        ]);

        $result = DB::transaction(function () use ($validated, $request): string {
            $ticket = ETicket::query()
                ->where(function ($query) use ($validated): void {
                    $query->where('qr_token', $validated['qr_token'])
                        ->orWhereHas('order', fn ($orderQuery) => $orderQuery->where('booking_code', $validated['qr_token']));
                })
                ->lockForUpdate()
                ->first();

            if (! $ticket || $ticket->status !== 'belum_dipakai') {
                return 'invalid';
            }

            $ticket->load('order.dailyQuota');
            $order = $ticket->order;

            if ($order->status !== 'dibayar' || $order->dailyQuota->visit_date->toDateString() !== now('Asia/Jakarta')->toDateString()) {
                return 'invalid';
            }

            $ticket->update([
                'status' => 'dipakai',
                'validated_by' => $request->user()->getKey(),
                'used_at' => now(),
            ]);
            $order->update(['status' => 'selesai']);
            $order->statusLogs()->create([
                'status' => 'selesai',
                'note' => 'E-ticket tervalidasi di lokasi.',
            ]);

            return 'valid';
        });

        return back()->with('ticket_validation', $result);
    }
}
