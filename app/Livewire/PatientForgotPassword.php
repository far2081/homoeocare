<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Reset Password — HOMEOCARE Pakistan')]
class PatientForgotPassword extends Component
{
    public string $email = '';
    public bool $linkSent = false;

    public function sendResetLink(): void
    {
        $this->validate([
            'email' => 'required|email',
        ]);

        Password::sendResetLink(['email' => $this->email]);

        // Always show generic confirmation so we never reveal whether an email exists
        $this->linkSent = true;
    }

    public function render()
    {
        return view('livewire.patient-forgot-password');
    }
}
