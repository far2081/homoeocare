<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\PlatformSetting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Patient Registration — HOMEOCARE Pakistan')]
class PatientRegister extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(): void
    {
        if (Auth::check() && Auth::user()->role === 'patient') {
            $this->redirectRoute('patient.dashboard', navigate: false);
        }
    }

    public function register(): void
    {
        if (!PlatformSetting::isEnabled('patient_registration_enabled')) {
            $this->addError('email', 'Patient registration is currently disabled.');
            return;
        }

        $validated = $this->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'required|string|min:7|max:30',
            'password' => 'required|string|min:8|max:100|confirmed',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'patient', // Enforced server-side
            ]);

            Appointment::whereNull('user_id')
                ->where('patient_email', $user->email)
                ->update(['user_id' => $user->id]);

            return $user;
        });

        Auth::login($user);
        session()->regenerate();

        $this->redirectRoute('patient.dashboard', navigate: false);
    }

    public function render()
    {
        $registrationOpen = PlatformSetting::isEnabled('patient_registration_enabled');
        return view('livewire.patient-register', compact('registrationOpen'));
    }
}
