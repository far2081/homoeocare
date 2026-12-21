<?php

namespace App\Livewire;

use App\Mail\ContactInquiryMail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Contact Us — HOMEOCARE Pakistan')]
class ContactPage extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $message = '';

    public bool $sent = false;

    public function submit(): void
    {
        $validated = $this->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|string|min:3|max:150',
            'message' => 'required|string|min:10|max:1500',
        ]);

        $contactMessage = ContactMessage::create($validated);

        try {
            Mail::to('farzunmir@gmail.com')->send(new ContactInquiryMail($contactMessage));
        } catch (\Throwable $e) {
            report($e);
        }

        $this->reset(['name', 'email', 'phone', 'subject', 'message']);
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.contact-page');
    }
}
