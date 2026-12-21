<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\ClinicPayment;
use App\Models\Consultation;
use App\Models\DoctorReview;
use App\Models\Prescription;
use Illuminate\Database\QueryException;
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
    public ?int $reviewingAppointmentId = null;
    public int $reviewRating = 5;
    public string $reviewTitle = '';
    public string $reviewComment = '';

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
        $this->reviewingAppointmentId = null;
        $this->resetErrorBag(['reviewRating', 'reviewTitle', 'reviewComment']);
    }

    public function canReview(Appointment $appointment): bool
    {
        return Auth::check()
            && Auth::user()->role === 'patient'
            && $appointment->user_id === Auth::id()
            && $appointment->status === 'completed'
            && !$appointment->review()->exists()
            && $appointment->doctor?->user_id !== Auth::id();
    }

    public function openReviewModal(int $appointmentId): void
    {
        $appointment = Appointment::with('doctor')
            ->where('id', $appointmentId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$this->canReview($appointment)) {
            $this->errorMessage = 'This appointment is not eligible for a review.';
            return;
        }

        $this->reviewingAppointmentId = $appointment->id;
        $this->reviewRating = 5;
        $this->reviewTitle = '';
        $this->reviewComment = '';
        $this->resetErrorBag(['reviewRating', 'reviewTitle', 'reviewComment']);
    }

    public function submitReview(): void
    {
        if (!$this->reviewingAppointmentId) {
            return;
        }

        $validated = $this->validate([
            'reviewRating' => 'required|integer|min:1|max:5',
            'reviewTitle' => 'nullable|string|max:120',
            'reviewComment' => 'required|string|min:10|max:1000',
        ]);

        $appointment = Appointment::with('doctor')
            ->where('id', $this->reviewingAppointmentId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$this->canReview($appointment)) {
            $this->errorMessage = 'This appointment is not eligible for a review.';
            $this->reviewingAppointmentId = null;
            return;
        }

        try {
            DoctorReview::create([
                'doctor_id' => $appointment->doctor_id,
                'user_id' => Auth::id(),
                'appointment_id' => $appointment->id,
                'rating' => $validated['reviewRating'],
                'title' => $validated['reviewTitle'] ? trim($validated['reviewTitle']) : null,
                'comment' => trim($validated['reviewComment']),
                'status' => 'pending',
                'is_verified_patient' => true,
            ]);
        } catch (QueryException) {
            $this->errorMessage = 'A review has already been submitted for this appointment.';
            $this->reviewingAppointmentId = null;
            return;
        }

        $this->reviewingAppointmentId = null;
        $this->reset(['reviewTitle', 'reviewComment']);
        $this->reviewRating = 5;
        $this->errorMessage = '';
        $this->flashMessage = 'Thank you! Your review has been submitted for moderation.';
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

        $query = Appointment::with(['doctor', 'review'])->where('user_id', $userId);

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

        $sharedConsultations = Consultation::with(['doctor', 'followUpAppointment'])
            ->where('patient_user_id', $userId)
            ->where('is_shared_with_patient', true)
            ->orderByDesc('consultation_date')
            ->get();

        $myPrescriptions = Prescription::with('doctor')
            ->where('patient_user_id', $userId)
            ->orderByDesc('prescription_date')
            ->get();

        $upcomingFollowUps = Consultation::with('doctor')
            ->where('patient_user_id', $userId)
            ->where('is_shared_with_patient', true)
            ->whereNotNull('follow_up_date')
            ->whereDate('follow_up_date', '>=', $today)
            ->orderBy('follow_up_date')
            ->get();

        $myPayments = ClinicPayment::with(['doctor', 'appointment'])
            ->where('patient_user_id', $userId)
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->get();

        return view('livewire.patient-dashboard', compact(
            'stats',
            'appointments',
            'selectedAppointment',
            'sharedConsultations',
            'myPrescriptions',
            'upcomingFollowUps',
            'myPayments'
        ));
    }
}
