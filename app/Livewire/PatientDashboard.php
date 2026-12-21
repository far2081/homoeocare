<?php

namespace App\Livewire;

use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Patient Dashboard — HOMEOCARE Pakistan')]
class PatientDashboard extends Component
{
    public string $activeTab = 'appointments'; // appointments, history, profile, settings
    public string $statusFilter = 'all';
    public string $flashMessage = '';
    public string $errorMessage = '';

    public ?int $viewingAppointmentId = null;

    // Profile fields
    public string $name = '';
    public string $email = '';
    public string $phone = '';

    // Password change fields
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
    }

    public function viewAppointment(int $id): void
    {
        $appointment = Appointment::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $this->viewingAppointmentId = $appointment->id;
    }

    public function closeModal(): void
    {
        $this->viewingAppointmentId = null;
    }

    public function canCancel(Appointment $appointment): bool
    {
        return $appointment->user_id === Auth::id()
            && $appointment->status !== 'cancelled'
            && ($appointment->preferred_date->isToday() || $appointment->preferred_date->isFuture());
    }

    public function cancelAppointment(int $id): void
    {
        $appointment = Appointment::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$this->canCancel($appointment)) {
            $this->errorMessage = 'This appointment can no longer be cancelled.';
            return;
        }

        $appointment->update([
            'status' => 'cancelled',
            'active_slot_key' => null,
        ]);
        $this->errorMessage = '';
        $this->flashMessage = "Appointment with {$appointment->doctor?->full_name} has been cancelled.";
    }

    public function updateProfile(): void
    {
        $validated = $this->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore(Auth::id())],
            'phone' => 'required|string|min:7|max:30',
        ]);

        Auth::user()->update($validated);
        $this->errorMessage = '';
        $this->flashMessage = 'Your profile information has been updated.';
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:8|max:100|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        $this->errorMessage = '';
        $this->flashMessage = 'Your password has been updated securely.';
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirectRoute('patient.login', navigate: false);
    }

    public function render()
    {
        $userId = Auth::id();
        $today = now()->toDateString();

        $stats = [
            'total' => Appointment::where('user_id', $userId)->count(),
            'pending' => Appointment::where('user_id', $userId)->where('status', 'requested')->count(),
            'confirmed' => Appointment::where('user_id', $userId)->where('status', 'confirmed')->count(),
            'cancelled' => Appointment::where('user_id', $userId)->where('status', 'cancelled')->count(),
            'upcoming' => Appointment::where('user_id', $userId)
                ->where('status', '!=', 'cancelled')
                ->whereDate('preferred_date', '>=', $today)
                ->count(),
        ];

        $query = Appointment::with('doctor')->where('user_id', $userId);

        if ($this->activeTab === 'history') {
            $query->where(function ($q) use ($today) {
                $q->whereDate('preferred_date', '<', $today)
                  ->orWhere('status', 'cancelled');
            });
        } elseif ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $appointments = $query->orderByDesc('preferred_date')->latest()->get();

        $selectedAppointment = $this->viewingAppointmentId
            ? Appointment::with('doctor')->where('id', $this->viewingAppointmentId)->where('user_id', $userId)->first()
            : null;

        return view('livewire.patient-dashboard', compact('stats', 'appointments', 'selectedAppointment'));
    }
}
