<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment)
    {
    }

    public function envelope(): Envelope
    {
        $label = $this->appointment->status === 'confirmed' ? 'Confirmed' : 'Cancelled';

        return new Envelope(
            subject: "Appointment {$label} — HOMEOCARE Pakistan",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.appointment-status',
        );
    }
}
