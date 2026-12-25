<?php

namespace App\Mail;

use App\Models\CafePartnership;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CafePartnershipRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public CafePartnership $partnership;

    public function __construct(CafePartnership $partnership)
    {
        $this->partnership = $partnership;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pembaruan Pengajuan Kemitraan Kafe - Eco-Recycle',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.cafe-rejected',
        );
    }
}