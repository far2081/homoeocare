<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Doctor Portal Login — HOMEOCARE Pakistan')]
class DoctorLogin extends Component
{
    public string $email = '';
    public string $password = '';
    public string $errorMessage = '';

    public function mount(): void
    {
        if (Auth::check() && Auth::user()->role === 'doctor') {
            $this->redirectRoute('doctor.dashboard', navigate: false);
        }
    }

    public function login(): void
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = 'doctor-login:' . Str::lower(trim($this->email)) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->errorMessage = "Too many login attempts. Please try again in {$seconds} seconds.";
            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            if (Auth::user()->role !== 'doctor' || Auth::user()->is_suspended) {
                $suspended = Auth::user()->is_suspended;
                Auth::logout();
                RateLimiter::hit($throttleKey, 60);
                $this->errorMessage = $suspended
                    ? 'Your account has been suspended. Please contact HOMEOCARE support.'
                    : 'Invalid credentials or insufficient permissions.';
                return;
            }

            RateLimiter::clear($throttleKey);
            session()->regenerate();
            $this->redirectRoute('doctor.dashboard', navigate: false);
            return;
        }

        RateLimiter::hit($throttleKey, 60);
        $this->errorMessage = 'Invalid credentials or insufficient permissions.';
    }

    public function render()
    {
        return view('livewire.doctor-login');
    }
}
