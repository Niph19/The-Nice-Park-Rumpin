<?php

namespace App\Mail;

use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Notification $notification, public ?string $ticketPng = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pembaruan pesanan / Order update: '.$this->notification->order->booking_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status',
            with: [
                'statusLabel' => $this->statusLabel(),
                'includesTicket' => $this->ticketPng !== null,
            ],
        );
    }

    public function attachments(): array
    {
        if ($this->ticketPng === null) {
            return [];
        }

        return [Attachment::fromData(
            fn (): string => $this->ticketPng,
            'e-ticket-'.$this->notification->order->booking_code.'.png',
        )->withMime('image/png')];
    }

    private function statusLabel(): string
    {
        return match (str_replace('order_status_', '', $this->notification->type)) {
            'menunggu_pembayaran' => 'Menunggu pembayaran / Awaiting payment',
            'dibayar' => 'Dibayar / Paid',
            'selesai' => 'Selesai / Completed',
            'dibatalkan' => 'Dibatalkan / Cancelled',
            'kedaluwarsa' => 'Kedaluwarsa / Expired',
            default => 'Diperbarui / Updated',
        };
    }
}
