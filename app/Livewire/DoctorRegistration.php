<?php

namespace App\Livewire;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Doctor Registration — HOMEOCARE Pakistan')]
class DoctorRegistration extends Component
{
    public string $full_name = '';
    public string $email = '';
    public string $password = '';
    public string $phone = '';
    public string $qualification = '';
    public string $nch_registration_number = '';
    public string $city = '';
    public string $clinic_name = '';
    public string $clinic_address = '';
    public string $areas_of_practice = '';

    public bool $registered = false;
    public ?string $submittedName = null;

    public function register(): void
    {
        $validated = $this->validate([
            'full_name' => 'required|string|min:3|max:120',
            'email' => 'required|email|max:150|unique:users,email|unique:doctors,email',
            'password' => 'required|string|min:8|max:100',
            'phone' => 'required|string|min:7|max:30',
            'qualification' => 'required|string|min:2|max:150',
            'nch_registration_number' => 'required|string|min:3|max:80',
            'city' => 'required|string|max:80',
            'clinic_name' => 'required|string|min:2|max:150',
            'clinic_address' => 'required|string|min:5|max:255',
            'areas_of_practice' => 'required|string|min:3|max:255',
        ], [
            'email.unique' => 'An account or doctor application with this email already exists.',
            'nch_registration_number.required' => 'Please enter your NCH registration number.',
            'areas_of_practice.required' => 'Please list at least one area of practice (e.g., Skin & Eczema, Respiratory).',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'doctor',
            ]);

            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $validated['phone']);
            if (str_starts_with($cleanWhatsapp, '03')) {
                $cleanWhatsapp = '92' . substr($cleanWhatsapp, 1);
            }

            Doctor::create([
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
                'application_status' => 'pending',
                'nch_verification_status' => 'unverified',
                'is_featured' => false,
                'is_demo' => false,
            ]);
        });

        $this->submittedName = $validated['full_name'];
        $this->reset([
            'full_name',
            'email',
            'password',
            'phone',
            'qualification',
            'nch_registration_number',
            'city',
            'clinic_name',
            'clinic_address',
            'areas_of_practice',
        ]);
        $this->registered = true;
    }

    public function render()
    {
        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala'];

        return view('livewire.doctor-registration', compact('cities'));
    }
}
