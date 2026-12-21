<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\ClinicPayment;
use App\Models\Consultation;
use App\Models\DoctorReview;
use App\Models\PatientComplaint;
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

    // Complaint fields
    public ?int $complaintAppointmentId = null;
    public string $complaintCategory = 'appointment';
    public string $complaintSubject = '';
    public string $complaintDescription = '';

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

    public function submitComplaint(): void
    {
        $validated = $this->validate([
            'complaintAppointmentId' => 'nullable|integer',
            'complaintCategory' => 'required|in:' . implode(',', array_keys(PatientComplaint::CATEGORIES)),
            'complaintSubject' => 'required|string|min:4|max:160',
            'complaintDescription' => 'required|string|min:10|max:2000',
        ]);

        $appointment = null;
        if (!empty($validated['complaintAppointmentId'])) {
            $appointment = Appointment::where('id', (int) $validated['complaintAppointmentId'])
                ->where('user_id', Auth::id())
                ->firstOrFail();
        }

        PatientComplaint::create([
            'patient_user_id' => Auth::id(),
            'doctor_id' => $appointment?->doctor_id,
            'appointment_id' => $appointment?->id,
            'category' => $validated['complaintCategory'],
            'subject' => trim($validated['complaintSubject']),
            'description' => trim($validated['complaintDescription']),
            'status' => 'open',
        ]);

        $this->reset(['complaintAppointmentId', 'complaintSubject', 'complaintDescription']);
        $this->complaintCategory = 'appointment';
        $this->errorMessage = '';
        $this->flashMessage = 'Your complaint has been submitted for administrative review.';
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

        $query = Appointment::with(['doctor', 'branch', 'review'])->where('user_id', $userId);

        if ($this->activeTab === 'history') {
            $query->where(function ($q) use ($today) {
                $q->whereDate('preferred_date', '<', $today)
                  ->orWhere('status', 'cancelled');
            });
        } elseif ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $appointments = $query->orderByDesc('preferred_date')->latest()->get();

        $allPatientAppointments = Appointment::with(['doctor', 'branch'])
            ->where('user_id', $userId)
            ->orderByDesc('preferred_date')
            ->get();

        $selectedAppointment = $this->viewingAppointmentId
            ? Appointment::with(['doctor', 'branch'])->where('id', $this->viewingAppointmentId)->where('user_id', $userId)->first()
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

        $myComplaints = PatientComplaint::with(['doctor', 'appointment'])
            ->where('patient_user_id', $userId)
            ->latest()
            ->get();

        // Chronological Visit History Timeline (strictly owned by this patient)
        $patientVisitTimeline = collect();
        foreach ($allPatientAppointments as $ap) {
            $patientVisitTimeline->push([
                'date' => $ap->preferred_date?->format('Y-m-d') ?? '',
                'type' => 'Appointment',
                'title' => ($ap->doctor?->full_name ?? 'Doctor') . ' — ' . ucfirst($ap->status)
                    . ($ap->branch ? ' (' . $ap->branch->name . ')' : ''),
                'detail' => trim(($ap->preferred_time ?: '') . ($ap->checked_in_at ? ' • Checked in' : '')),
            ]);
        }
        foreach ($sharedConsultations as $sc) {
            $patientVisitTimeline->push([
                'date' => $sc->consultation_date?->format('Y-m-d') ?? '',
                'type' => 'Consultation',
                'title' => ($sc->doctor?->full_name ?? 'Doctor') . ' — Shared Consultation',
                'detail' => \Illuminate\Support\Str::limit($sc->presenting_complaints, 100)
                    . ($sc->follow_up_date ? ' • Follow-up: ' . $sc->follow_up_date->format('M d, Y') : ''),
            ]);
        }
        foreach ($myPrescriptions as $rx) {
            $patientVisitTimeline->push([
                'date' => $rx->prescription_date?->format('Y-m-d') ?? '',
                'type' => 'Prescription',
                'title' => 'Rx #' . $rx->id . ' — ' . ($rx->doctor?->full_name ?? 'Doctor'),
                'detail' => collect($rx->items ?? [])->pluck('medicine')->filter()->implode(', '),
            ]);
        }
        foreach ($myPayments as $pay) {
            $patientVisitTimeline->push([
                'date' => $pay->payment_date?->format('Y-m-d') ?? '',
                'type' => 'Payment',
                'title' => "Receipt {$pay->receipt_number} (" . str_replace('_', ' ', ucfirst($pay->status)) . ')',
                'detail' => 'Fee: PKR ' . number_format((float) $pay->total_fee, 0) . ' • Paid: PKR ' . number_format((float) $pay->amount_paid, 0),
            ]);
        }
        $patientVisitTimeline = $patientVisitTimeline->sortByDesc('date')->values();

        // Patient Notifications & Activity Feed (derived from real records)
        $patientNotifications = collect();
        foreach ($upcomingFollowUps as $fu) {
            $patientNotifications->push([
                'date' => $fu->follow_up_date?->format('Y-m-d') ?? $today,
                'badge' => 'Follow-Up Reminder',
                'message' => "Upcoming follow-up with {$fu->doctor?->full_name} on {$fu->follow_up_date->format('M d, Y')}.",
            ]);
        }
        foreach ($allPatientAppointments->whereIn('status', ['confirmed', 'cancelled'])->take(5) as $ap) {
            $patientNotifications->push([
                'date' => $ap->updated_at?->format('Y-m-d') ?? $today,
                'badge' => 'Appointment ' . ucfirst($ap->status),
                'message' => "Your appointment with {$ap->doctor?->full_name} on {$ap->preferred_date->format('M d, Y')} is {$ap->status}.",
            ]);
        }
        foreach ($myComplaints->whereNotNull('admin_response') as $mc) {
            $patientNotifications->push([
                'date' => $mc->reviewed_at?->format('Y-m-d') ?? $today,
                'badge' => 'Complaint ' . ucfirst(str_replace('_', ' ', $mc->status)),
                'message' => "Admin response on '{$mc->subject}': {$mc->admin_response}",
            ]);
        }
        $patientNotifications = $patientNotifications->sortByDesc('date')->values();

        return view('livewire.patient-dashboard', compact(
            'stats',
            'appointments',
            'allPatientAppointments',
            'selectedAppointment',
            'sharedConsultations',
            'myPrescriptions',
            'upcomingFollowUps',
            'myPayments',
            'myComplaints',
            'patientVisitTimeline',
            'patientNotifications'
        ));
    }
}
