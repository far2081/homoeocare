<?php

namespace Tests\Feature;

use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorLogin;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class DoctorPortalTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorWithUser(string $email = 'doctor@clinic.pk'): array
    {
        $user = User::create([
            'name' => 'Dr. Test Practitioner',
            'email' => $email,
            'password' => Hash::make('secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Test Practitioner',
            'slug' => Doctor::generateUniqueSlug('Dr. Test Practitioner'),
            'email' => $email,
            'phone' => '+92 300 1234567',
            'whatsapp' => '923001234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-5544',
            'city' => 'Lahore',
            'clinic_name' => 'Lahore Homeo Care',
            'clinic_address' => 'Gulberg II, Lahore',
            'areas_of_practice' => 'Skin & Eczema, Migraine',
            'application_status' => 'pending',
            'nch_verification_status' => 'unverified',
        ]);

        return [$user, $doctor];
    }

    public function test_unauthenticated_and_non_doctor_users_cannot_access_doctor_dashboard(): void
    {
        $this->get('/doctor/dashboard')->assertRedirect(route('doctor.login'));

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('StrongPass123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/doctor/dashboard')
            ->assertForbidden();
    }

    public function test_doctor_can_login_and_rate_limiting_applies(): void
    {
        [$user, $doctor] = $this->createDoctorWithUser();

        Livewire::test(DoctorLogin::class)
            ->set('email', $user->email)
            ->set('password', 'secret1234')
            ->call('login')
            ->assertRedirect(route('doctor.dashboard'));

        auth()->logout();

        $component = Livewire::test(DoctorLogin::class)
            ->set('email', 'wrong@clinic.pk')
            ->set('password', 'bad-pass');

        for ($i = 0; $i < 5; $i++) {
            $component->call('login')
                ->assertSet('errorMessage', 'Invalid credentials or insufficient permissions.');
        }

        $component->call('login');
        $this->assertStringContainsString('Too many login attempts', $component->get('errorMessage'));
    }

    public function test_doctor_can_update_profile_without_changing_approval_or_nch_status(): void
    {
        [$user, $doctor] = $this->createDoctorWithUser();

        $this->actingAs($user);

        Livewire::test(DoctorDashboard::class)
            ->set('clinic_name', 'Updated Gulberg Clinic')
            ->set('consultation_fee', 1800)
            ->set('consultation_availability', 'Mon – Fri, 4:00 PM – 8:00 PM')
            ->call('updateProfile')
            ->assertHasNoErrors();

        $doctor->refresh();
        $this->assertSame('Updated Gulberg Clinic', $doctor->clinic_name);
        $this->assertSame(1800, $doctor->consultation_fee);
        $this->assertSame('pending', $doctor->application_status);
        $this->assertSame('unverified', $doctor->nch_verification_status);
    }

    public function test_doctor_can_manage_own_appointments_only(): void
    {
        [$user, $doctor] = $this->createDoctorWithUser();
        $doctor->update(['application_status' => 'approved']);
        [$otherUser, $otherDoctor] = $this->createDoctorWithUser('other@clinic.pk');

        $ownAppt = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Bilal Raza',
            'patient_phone' => '03001112223',
            'preferred_date' => now()->addDay()->format('Y-m-d'),
            'status' => 'requested',
        ]);

        $otherAppt = Appointment::create([
            'doctor_id' => $otherDoctor->id,
            'patient_name' => 'Other Patient',
            'patient_phone' => '03009998887',
            'preferred_date' => now()->addDay()->format('Y-m-d'),
            'status' => 'requested',
        ]);

        $this->actingAs($user);

        Livewire::test(DoctorDashboard::class)
            ->call('updateAppointmentStatus', $ownAppt->id, 'confirmed')
            ->assertHasNoErrors();

        $this->assertSame('confirmed', $ownAppt->fresh()->status);

        Livewire::test(DoctorDashboard::class)
            ->call('updateAppointmentStatus', $otherAppt->id, 'cancelled')
            ->assertNotFound();

        $this->assertSame('requested', $otherAppt->fresh()->status);
    }
}
