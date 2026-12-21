<?php

namespace App\Livewire;

use App\Mail\AppointmentStatusMail;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Doctor Dashboard — HOMEOCARE Pakistan')]
class DoctorDashboard extends Component
{
    public Doctor $doctor;

    public string $activeTab = 'appointments'; // appointments, profile
    public string $flashMessage = '';

    // Editable clinic/practice fields
    public string $phone = '';
    public string $whatsapp = '';
    public string $city = '';
    public string $clinic_name = '';
    public string $clinic_address = '';
    public string $areas_of_practice = '';
    public string $bio = '';
    public string $consultation_availability = '';
    public ?int $consultation_fee = null;
    public int $experience_years = 5;

    public function mount(): void
    {
        $user = Auth::user();
        $doctor = $user->doctor;

        if (!$doctor) {
            abort(404, 'Doctor profile not found for this account.');
        }

        $this->doctor = $doctor;
        $this->fillProfileFields();
    }

    protected function fillProfileFields(): void
    {
        $this->phone = $this->doctor->phone ?? '';
        $this->whatsapp = $this->doctor->whatsapp ?? '';
        $this->city = $this->doctor->city ?? '';
        $this->clinic_name = $this->doctor->clinic_name ?? '';
        $this->clinic_address = $this->doctor->clinic_address ?? '';
        $this->areas_of_practice = $this->doctor->areas_of_practice ?? '';
        $this->bio = $this->doctor->bio ?? '';
        $this->consultation_availability = $this->doctor->consultation_availability ?? '';
        $this->consultation_fee = $this->doctor->consultation_fee;
        $this->experience_years = $this->doctor->experience_years ?? 5;
    }

    public function updateProfile(): void
    {
        $validated = $this->validate([
            'phone' => 'required|string|min:7|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'city' => 'required|string|max:80',
            'clinic_name' => 'required|string|min:2|max:150',
            'clinic_address' => 'required|string|min:5|max:255',
            'areas_of_practice' => 'required|string|min:3|max:255',
            'bio' => 'nullable|string|max:1000',
            'consultation_availability' => 'required|string|min:3|max:150',
            'consultation_fee' => 'nullable|integer|min:0|max:50000',
            'experience_years' => 'required|integer|min:0|max:70',
        ]);

        // Only update practice details; never allow self-approval or NCH self-verification
        $this->doctor->update($validated);
        $this->doctor->refresh();
        $this->flashMessage = 'Practice profile updated successfully.';
    }

    public function updateAppointmentStatus(int $appointmentId, string $status): void
    {
        if (!in_array($status, ['confirmed', 'cancelled'], true)) {
            return;
        }

        $appointment = Appointment::where('id', $appointmentId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        if ($appointment->status === $status) {
            return;
        }

        $appointment->update(['status' => $status]);

        if (!empty($appointment->patient_email)) {
            try {
                Mail::to($appointment->patient_email)->send(new AppointmentStatusMail($appointment->load('doctor')));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "Appointment for {$appointment->patient_name} marked as {$status}.";
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirectRoute('doctor.login', navigate: false);
    }

    public function render()
    {
        $appointments = $this->doctor->appointments()->latest()->get();
        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala'];

        return view('livewire.doctor-dashboard', compact('appointments', 'cities'));
    }
}
