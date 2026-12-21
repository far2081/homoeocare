<?php

namespace App\Mail;

use App\Models\Doctor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClinicalUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Doctor $doctor,
        public string $patientName,
        public string $updateType, // consultation, prescription, follow_up
        public ?string $followUpDate = null
    ) {
    }

    public function envelope(): Envelope
    {
        $subject = match ($this->updateType) {
            'prescription' => 'New Prescription Available — HOMEOCARE Pakistan',
            'follow_up' => 'Follow-Up Appointment Scheduled — HOMEOCARE Pakistan',
            default => 'Consultation Record Updated — HOMEOCARE Pakistan',
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.clinical-update',
        );
    }
}
