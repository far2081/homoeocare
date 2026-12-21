<?php

namespace App\Livewire;

use App\Models\Doctor;
use App\Models\DoctorVerificationDocument;
use App\Models\PlatformSetting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Doctor Registration — HOMEOCARE Pakistan')]
class DoctorRegistration extends Component
{
    use WithFileUploads;

    public string $full_name = '';
    public string $email = '';
    public string $password = '';
    public string $phone = '';
    public string $whatsapp = '';
    public string $qualification = '';
    public string $nch_registration_number = '';
    public string $city = '';
    public string $clinic_name = '';
    public string $clinic_address = '';
    public string $areas_of_practice = '';
    public int $experience_years = 1;
    public ?int $consultation_fee = null;
    public string $bio = '';
    public $nch_certificate = null;
    public $qualification_certificate = null;

    public bool $registered = false;
    public ?string $submittedName = null;

    public function register(): void
    {
        if (!PlatformSetting::isEnabled('doctor_applications_enabled')) {
            $this->addError('full_name', 'Doctor applications are currently closed.');
            return;
        }

        $validated = $this->validate([
            'full_name' => 'required|string|min:3|max:120',
            'email' => 'required|email|max:150|unique:users,email|unique:doctors,email',
            'password' => 'required|string|min:8|max:100',
            'phone' => 'required|string|min:7|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'qualification' => 'required|string|min:2|max:150',
            'nch_registration_number' => 'required|string|min:3|max:80|unique:doctors,nch_registration_number',
            'city' => 'required|string|max:80',
            'clinic_name' => 'required|string|min:2|max:150',
            'clinic_address' => 'required|string|min:5|max:255',
            'areas_of_practice' => 'required|string|min:3|max:255',
            'experience_years' => 'nullable|integer|min:0|max:70',
            'consultation_fee' => 'nullable|integer|min:0|max:50000',
            'bio' => 'nullable|string|max:1000',
            'nch_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'qualification_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ], [
            'email.unique' => 'An account or doctor application with this email already exists.',
            'nch_registration_number.required' => 'Please enter your NCH registration number.',
            'nch_registration_number.unique' => 'A doctor application with this NCH registration number already exists.',
            'areas_of_practice.required' => 'Please list at least one area of practice (e.g., Skin & Eczema, Respiratory).',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'doctor',
            ]);

            $rawWhatsapp = $validated['whatsapp'] ?: $validated['phone'];
            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $rawWhatsapp);
            if (str_starts_with($cleanWhatsapp, '03')) {
                $cleanWhatsapp = '92' . substr($cleanWhatsapp, 1);
            }

            $hasNchCert = $this->nch_certificate instanceof UploadedFile;

            $doctor = Doctor::create([
                'user_id' => $user->id,
                'full_name' => $validated['full_name'],
                'slug' => Doctor::generateUniqueSlug($validated['full_name']),
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'whatsapp' => $cleanWhatsapp ?: null,
                'qualification' => $validated['qualification'],
                'nch_registration_number' => $validated['nch_registration_number'],
                'city' => $validated['city'],
                'clinic_name' => $validated['clinic_name'],
                'clinic_address' => $validated['clinic_address'],
                'areas_of_practice' => $validated['areas_of_practice'],
                'experience_years' => $validated['experience_years'] ?? 1,
                'consultation_fee' => $validated['consultation_fee'],
                'bio' => $validated['bio'] ?: null,
                'application_status' => 'pending',
                'nch_verification_status' => $hasNchCert ? 'pending_review' : 'unverified',
                'nch_submitted_at' => $hasNchCert ? now() : null,
                'is_featured' => false,
                'is_demo' => false,
            ]);

            if ($this->nch_certificate instanceof UploadedFile) {
                $this->storeDocument($doctor, $this->nch_certificate, 'nch_certificate');
            }
            if ($this->qualification_certificate instanceof UploadedFile) {
                $this->storeDocument($doctor, $this->qualification_certificate, 'qualification_certificate');
            }
        });

        $this->submittedName = $validated['full_name'];
        $this->reset([
            'full_name',
            'email',
            'password',
            'phone',
            'whatsapp',
            'qualification',
            'nch_registration_number',
            'city',
            'clinic_name',
            'clinic_address',
            'areas_of_practice',
            'consultation_fee',
            'bio',
            'nch_certificate',
            'qualification_certificate',
        ]);
        $this->experience_years = 1;
        $this->registered = true;
    }

    protected function storeDocument(Doctor $doctor, UploadedFile $file, string $type): void
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $safeFilename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $file->storeAs('nch-documents/' . $doctor->id, $safeFilename, 'local');

        DoctorVerificationDocument::create([
            'doctor_id' => $doctor->id,
            'document_type' => $type,
            'stored_path' => $storedPath,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 150, ''),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'file_size' => $file->getSize() ?? 0,
        ]);
    }

    public function render()
    {
        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala'];
        $applicationsOpen = PlatformSetting::isEnabled('doctor_applications_enabled');

        return view('livewire.doctor-registration', compact('cities', 'applicationsOpen'));
    }
}
