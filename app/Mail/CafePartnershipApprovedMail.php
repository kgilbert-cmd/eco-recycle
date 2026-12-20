<?php

namespace App\Mail;

use App\Models\CafePartnership;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CafePartnershipApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CafePartnership $partnership)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pengajuan Mitra Kafe Disetujui — Eco-Recycle Surabaya',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.cafe-approved',
        );
    }
}