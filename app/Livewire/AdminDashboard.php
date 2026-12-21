<?php

namespace App\Livewire;

use App\Mail\DoctorApplicationStatusMail;
use App\Mail\NchVerificationStatusMail;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\ContactMessage;
use App\Models\Doctor;
use App\Models\MedicalStore;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Admin Dashboard — HOMEOCARE Pakistan')]
class AdminDashboard extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';
    public string $appointmentSearch = '';
    public string $appointmentStatusFilter = 'all';
    public string $activeTab = 'doctors'; // doctors, appointments, messages

    public ?int $viewingDoctorId = null;
    public ?int $viewingAppointmentId = null;
    public string $adminNotes = '';
    public string $verificationReason = '';
    public string $flashMessage = '';

    public function mount(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->redirectRoute('admin.login', navigate: false);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirectRoute('admin.login', navigate: false);
    }

    public function viewDoctor(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $this->viewingDoctorId = $doctor->id;
        $this->adminNotes = $doctor->admin_notes ?? '';
        $this->verificationReason = $doctor->nch_review_reason ?? '';
        $this->resetErrorBag('verificationReason');
    }

    public function closeModal(): void
    {
        $this->viewingDoctorId = null;
        $this->viewingAppointmentId = null;
        $this->adminNotes = '';
        $this->verificationReason = '';
        $this->resetErrorBag('verificationReason');
    }

    public function viewAppointment(int $id): void
    {
        $this->viewingAppointmentId = Appointment::findOrFail($id)->id;
    }

    public function saveNotes(): void
    {
        if ($this->viewingDoctorId) {
            $doctor = Doctor::findOrFail($this->viewingDoctorId);
            $doctor->update(['admin_notes' => $this->adminNotes]);
            $this->flashMessage = "Notes saved for {$doctor->full_name}.";
        }
    }

    public function approveDoctor(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $wasApproved = $doctor->application_status === 'approved';

        // Approving listing does NOT alter NCH verification status — kept strictly separate
        $doctor->update(['application_status' => 'approved']);

        if (!$wasApproved && !empty($doctor->email)) {
            try {
                Mail::to($doctor->email)->send(new DoctorApplicationStatusMail($doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "Application approved for {$doctor->full_name}. NCH verification remains '{$doctor->nch_verification_status}'.";
    }

    public function rejectDoctor(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $wasRejected = $doctor->application_status === 'rejected';

        $doctor->update(['application_status' => 'rejected']);

        if (!$wasRejected && !empty($doctor->email)) {
            try {
                Mail::to($doctor->email)->send(new DoctorApplicationStatusMail($doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "Application rejected for {$doctor->full_name}.";
    }

    public function setPendingDoctor(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['application_status' => 'pending']);
        $this->flashMessage = "Application moved back to pending for {$doctor->full_name}.";
    }

    public function updateNchVerification(int $id, string $status): void
    {
        if (!in_array($status, ['unverified', 'pending_review', 'verified', 'rejected', 'more_info_required'], true)) {
            return;
        }
        $doctor = Doctor::findOrFail($id);
        $changed = $doctor->nch_verification_status !== $status;

        $doctor->update([
            'nch_verification_status' => $status,
            'nch_reviewed_at' => now(),
        ]);

        if ($changed && !empty($doctor->email) && in_array($status, ['verified', 'rejected', 'more_info_required'], true)) {
            try {
                Mail::to($doctor->email)->send(new NchVerificationStatusMail($doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "NCH verification status updated to '{$status}' for {$doctor->full_name}.";
    }

    public function reviewNchVerification(int $id, string $status): void
    {
        if (!in_array($status, ['verified', 'rejected', 'more_info_required'], true)) {
            return;
        }

        if (in_array($status, ['rejected', 'more_info_required'], true)) {
            $this->validate([
                'verificationReason' => 'required|string|min:5|max:1000',
            ], [
                'verificationReason.required' => 'Please provide a reason or review note when rejecting or requesting more information.',
            ]);
        }

        $doctor = Doctor::findOrFail($id);
        $changed = $doctor->nch_verification_status !== $status;

        $doctor->update([
            'nch_verification_status' => $status,
            'nch_reviewed_at' => now(),
            'nch_review_reason' => in_array($status, ['rejected', 'more_info_required'], true)
                ? trim($this->verificationReason)
                : ($this->verificationReason ? trim($this->verificationReason) : null),
        ]);

        if ($changed && !empty($doctor->email)) {
            try {
                Mail::to($doctor->email)->send(new NchVerificationStatusMail($doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "NCH verification marked as '" . str_replace('_', ' ', $status) . "' for {$doctor->full_name}.";
    }

    public function toggleFeatured(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['is_featured' => !$doctor->is_featured]);
        $this->flashMessage = $doctor->is_featured
            ? "{$doctor->full_name} is now featured on the homepage."
            : "{$doctor->full_name} removed from homepage featured list.";
    }

    public function render()
    {
        $stats = [
            'total_doctors' => Doctor::count(),
            'pending_applications' => Doctor::where('application_status', 'pending')->count(),
            'approved_doctors' => Doctor::where('application_status', 'approved')->count(),
            'rejected_applications' => Doctor::where('application_status', 'rejected')->count(),
            'clinics' => Clinic::count(),
            'stores' => MedicalStore::count(),
        ];

        $doctorQuery = Doctor::withCount('verificationDocuments');

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $doctorQuery->where(function ($q) use ($term) {
                $q->where('full_name', 'like', $term)
                  ->orWhere('email', 'like', $term)
                  ->orWhere('city', 'like', $term)
                  ->orWhere('nch_registration_number', 'like', $term)
                  ->orWhere('clinic_name', 'like', $term);
            });
        }

        match ($this->statusFilter) {
            'pending', 'approved', 'rejected' => $doctorQuery->where('application_status', $this->statusFilter),
            'nch_pending' => $doctorQuery->where('nch_verification_status', 'pending_review'),
            'nch_verified' => $doctorQuery->where('nch_verification_status', 'verified'),
            'nch_unverified' => $doctorQuery->whereIn('nch_verification_status', ['unverified', 'rejected', 'more_info_required']),
            default => null,
        };

        $doctors = $doctorQuery->latest()->paginate(10);
        $selectedDoctor = $this->viewingDoctorId
            ? Doctor::with('verificationDocuments')->find($this->viewingDoctorId)
            : null;
        $selectedAppointment = $this->viewingAppointmentId
            ? Appointment::with('doctor')->find($this->viewingAppointmentId)
            : null;

        $apptQuery = Appointment::with('doctor');

        if ($this->appointmentSearch !== '') {
            $term = '%' . trim($this->appointmentSearch) . '%';
            $apptQuery->where(function ($q) use ($term) {
                $q->where('patient_name', 'like', $term)
                  ->orWhere('preferred_date', 'like', $term)
                  ->orWhereHas('doctor', function ($dq) use ($term) {
                      $dq->where('full_name', 'like', $term)
                         ->orWhere('clinic_name', 'like', $term);
                  });
            });
        }

        if ($this->appointmentStatusFilter !== 'all') {
            $apptQuery->where('status', $this->appointmentStatusFilter);
        }

        $appointments = $apptQuery->orderByDesc('preferred_date')->latest()->take(50)->get();

        // Detect any scheduling conflicts (same doctor_id + preferred_date + slot_start_time with >1 active booking)
        $conflictKeys = Appointment::whereIn('status', ['requested', 'confirmed'])
            ->whereNotNull('slot_start_time')
            ->selectRaw('doctor_id, preferred_date, slot_start_time, COUNT(*) as cnt')
            ->groupBy('doctor_id', 'preferred_date', 'slot_start_time')
            ->having('cnt', '>', 1)
            ->get()
            ->map(fn ($r) => $r->doctor_id . '|' . \Carbon\Carbon::parse($r->preferred_date)->toDateString() . '|' . $r->slot_start_time)
            ->all();

        $messages = ContactMessage::latest()->take(20)->get();

        return view('livewire.admin-dashboard', compact(
            'stats',
            'doctors',
            'selectedDoctor',
            'selectedAppointment',
            'appointments',
            'conflictKeys',
            'messages'
        ));
    }
}
