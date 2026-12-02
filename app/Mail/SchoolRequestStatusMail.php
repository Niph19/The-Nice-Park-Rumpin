<?php

namespace App\Mail;

use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SchoolRequestStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Notification $notification) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Status permintaan sekolah / School request status');
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.school-request-status',
            with: ['statusLabel' => $this->statusLabel()],
        );
    }

    private function statusLabel(): string
    {
        return match (str_replace('school_request_status_', '', $this->notification->type)) {
            'diajukan' => 'Diajukan / Submitted',
            'ditinjau' => 'Ditinjau / Under review',
            'perlu_revisi' => 'Perlu revisi / Revision requested',
            'disetujui' => 'Disetujui / Approved',
            'ditolak' => 'Ditolak / Rejected',
            'dibatalkan' => 'Dibatalkan / Cancelled',
            'kedaluwarsa' => 'Kedaluwarsa / Expired',
            default => 'Diperbarui / Updated',
        };
    }
}
