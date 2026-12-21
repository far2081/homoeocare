<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Admin Portal Login — HOMEOCARE Pakistan')]
class AdminLogin extends Component
{
    public string $email = '';
    public string $password = '';
    public string $errorMessage = '';

    public function mount(): void
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $this->redirectRoute('admin.dashboard', navigate: false);
        }
    }

    public function fillDemoCredentials(): void
    {
        if (!app()->environment('local')) {
            return;
        }

        $this->email = 'admin@homeocare.pk';
        $this->password = 'password123';
        $this->errorMessage = '';
    }

    public function login(): void
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::lower(trim($this->email)) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->errorMessage = "Too many login attempts. Please try again in {$seconds} seconds.";
            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                RateLimiter::hit($throttleKey, 60);
                $this->errorMessage = 'Invalid credentials or insufficient permissions.';
                return;
            }

            RateLimiter::clear($throttleKey);
            session()->regenerate();
            $this->redirectRoute('admin.dashboard', navigate: false);
            return;
        }

        RateLimiter::hit($throttleKey, 60);
        $this->errorMessage = 'Invalid credentials or insufficient permissions.';
    }

    public function render()
    {
        return view('livewire.admin-login');
    }
}
