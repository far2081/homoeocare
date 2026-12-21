<?php

namespace App\Mail;

use App\Models\Doctor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NchVerificationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Doctor $doctor)
    {
    }

    public function envelope(): Envelope
    {
        $subject = match ($this->doctor->nch_verification_status) {
            'pending_review' => 'NCH Verification Submission Received — HOMEOCARE Pakistan',
            'verified' => 'NCH Verification Approved — HOMEOCARE Pakistan',
            'rejected' => 'NCH Verification Rejected — HOMEOCARE Pakistan',
            'more_info_required' => 'Additional Information Required for NCH Verification — HOMEOCARE Pakistan',
            default => 'NCH Verification Status Update — HOMEOCARE Pakistan',
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.nch-verification-status',
        );
    }
}
