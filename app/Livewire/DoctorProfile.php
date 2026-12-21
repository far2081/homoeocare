<?php

namespace App\Livewire;

use App\Mail\AppointmentRequestedMail;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class DoctorProfile extends Component
{
    public Doctor $doctor;

    public bool $showAppointmentModal = false;
    public bool $appointmentSubmitted = false;

    public string $patient_name = '';
    public string $patient_phone = '';
    public string $patient_email = '';
    public string $preferred_date = '';
    public string $preferred_time = 'Evening (5:00 PM – 8:00 PM)';
    public string $notes = '';

    public function mount(string $slug): void
    {
        $this->doctor = Doctor::where('slug', $slug)
            ->where('application_status', 'approved')
            ->firstOrFail();

        $this->preferred_date = now()->addDay()->format('Y-m-d');

        if (Auth::check() && Auth::user()->role === 'patient') {
            $user = Auth::user();
            $this->patient_name = $user->name;
            $this->patient_phone = $user->phone ?? '';
            $this->patient_email = $user->email;
        }
    }

    public function openAppointmentModal(): void
    {
        $this->appointmentSubmitted = false;
        $this->showAppointmentModal = true;
    }

    public function submitAppointment(): void
    {
        $validated = $this->validate([
            'patient_name' => 'required|string|min:2|max:120',
            'patient_phone' => 'required|string|min:7|max:30',
            'patient_email' => 'nullable|email|max:120',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'nullable|string|max:60',
            'notes' => 'nullable|string|max:500',
        ]);

        $appointment = Appointment::create([
            'doctor_id' => $this->doctor->id,
            'user_id' => (Auth::check() && Auth::user()->role === 'patient') ? Auth::id() : null,
            'patient_name' => $validated['patient_name'],
            'patient_phone' => $validated['patient_phone'],
            'patient_email' => $validated['patient_email'] ?: null,
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'notes' => $validated['notes'] ?: null,
            'status' => 'requested',
        ]);

        if (!empty($this->doctor->email)) {
            try {
                Mail::to($this->doctor->email)->send(new AppointmentRequestedMail($appointment->load('doctor')));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->reset(['patient_name', 'patient_phone', 'patient_email', 'notes']);
        $this->appointmentSubmitted = true;
    }

    public function render()
    {
        return view('livewire.doctor-profile')
            ->title($this->doctor->full_name . ' — HOMEOCARE Pakistan');
    }
}
