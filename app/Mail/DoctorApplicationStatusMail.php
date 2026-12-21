<?php

namespace App\Mail;

use App\Models\Doctor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DoctorApplicationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Doctor $doctor)
    {
    }

    public function envelope(): Envelope
    {
        $label = $this->doctor->application_status === 'approved' ? 'Approved' : 'Update';

        return new Envelope(
            subject: "Doctor Application {$label} — HOMEOCARE Pakistan",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.doctor-application-status',
        );
    }
}
