<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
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

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                $this->errorMessage = 'Access denied. This account does not have administrator privileges.';
                return;
            }

            session()->regenerate();
            $this->redirectRoute('admin.dashboard', navigate: false);
            return;
        }

        $this->errorMessage = 'Invalid email or password. Use the demo credentials shown below for local MVP testing.';
    }

    public function render()
    {
        return view('livewire.admin-login');
    }
}
