<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PickupRescheduledMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pickup;
    public $newSchedule;
    public $reason;

    public function __construct($pickup, $newSchedule, $reason)
    {
        $this->pickup = $pickup;
        $this->newSchedule = $newSchedule;
        $this->reason = $reason;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Jadwal Penjemputan Sampah Diubah (Reschedule) - Eco-Recycle',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pickup_rescheduled',
        );
    }
}