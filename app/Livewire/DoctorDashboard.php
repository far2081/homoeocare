<?php

namespace App\Livewire;

use App\Mail\AppointmentStatusMail;
use App\Mail\NchVerificationStatusMail;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorVerificationDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Doctor Dashboard — HOMEOCARE Pakistan')]
class DoctorDashboard extends Component
{
    use WithFileUploads;

    public Doctor $doctor;

    public string $activeTab = 'appointments'; // appointments, profile, verification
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

    // NCH Verification submission fields
    public string $nch_registration_number = '';
    public $nch_certificate = null;
    public $qualification_certificate = null;
    public $supporting_document = null;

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
        $this->nch_registration_number = $this->doctor->nch_registration_number ?? '';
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

    public function submitVerification(): void
    {
        if ($this->doctor->nch_verification_status === 'verified') {
            return;
        }

        $this->validate([
            'nch_registration_number' => 'required|string|min:3|max:80',
            'nch_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'qualification_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'supporting_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ], [
            'nch_certificate.required' => 'Please upload your NCH registration certificate (PDF, JPG, or PNG).',
            'nch_certificate.mimes' => 'Only PDF, JPG, and PNG files are allowed.',
            'qualification_certificate.mimes' => 'Only PDF, JPG, and PNG files are allowed.',
            'supporting_document.mimes' => 'Only PDF, JPG, and PNG files are allowed.',
        ]);

        $this->storeVerificationDocument($this->nch_certificate, 'nch_certificate');

        if ($this->qualification_certificate instanceof UploadedFile) {
            $this->storeVerificationDocument($this->qualification_certificate, 'qualification_certificate');
        }

        if ($this->supporting_document instanceof UploadedFile) {
            $this->storeVerificationDocument($this->supporting_document, 'supporting_document');
        }

        $this->doctor->update([
            'nch_registration_number' => $this->nch_registration_number,
            'nch_verification_status' => 'pending_review',
            'nch_submitted_at' => now(),
        ]);

        $this->doctor->refresh();
        $this->reset(['nch_certificate', 'qualification_certificate', 'supporting_document']);

        if (!empty($this->doctor->email)) {
            try {
                Mail::to($this->doctor->email)->send(new NchVerificationStatusMail($this->doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = 'NCH verification documents submitted for administrative review.';
    }

    protected function storeVerificationDocument(UploadedFile $file, string $type): void
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $safeFilename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $file->storeAs('nch-documents/' . $this->doctor->id, $safeFilename, 'local');

        DoctorVerificationDocument::create([
            'doctor_id' => $this->doctor->id,
            'document_type' => $type,
            'stored_path' => $storedPath,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 150, ''),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'file_size' => $file->getSize() ?? 0,
        ]);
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
        $documents = $this->doctor->verificationDocuments()->latest()->get();
        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala'];

        return view('livewire.doctor-dashboard', compact('appointments', 'documents', 'cities'));
    }
}
