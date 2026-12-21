<?php

namespace App\Livewire;

use App\Mail\DoctorApplicationStatusMail;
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

#[Layout('layouts.app')]
#[Title('Admin Dashboard — HOMEOCARE Pakistan')]
class AdminDashboard extends Component
{
    public string $search = '';
    public string $statusFilter = 'all';
    public string $activeTab = 'doctors'; // doctors, appointments, messages

    public ?int $viewingDoctorId = null;
    public string $adminNotes = '';
    public string $flashMessage = '';

    public function mount(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->redirectRoute('admin.login', navigate: false);
        }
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
    }

    public function closeModal(): void
    {
        $this->viewingDoctorId = null;
        $this->adminNotes = '';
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
        if (!in_array($status, ['unverified', 'pending_review', 'verified'], true)) {
            return;
        }
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['nch_verification_status' => $status]);
        $this->flashMessage = "NCH verification status updated to '{$status}' for {$doctor->full_name}.";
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

        $doctorQuery = Doctor::query();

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

        if ($this->statusFilter !== 'all') {
            $doctorQuery->where('application_status', $this->statusFilter);
        }

        $doctors = $doctorQuery->latest()->get();
        $selectedDoctor = $this->viewingDoctorId ? Doctor::find($this->viewingDoctorId) : null;
        $appointments = Appointment::with('doctor')->latest()->take(20)->get();
        $messages = ContactMessage::latest()->take(20)->get();

        return view('livewire.admin-dashboard', compact('stats', 'doctors', 'selectedDoctor', 'appointments', 'messages'));
    }
}
