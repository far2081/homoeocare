<?php

namespace Tests\Feature;

use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorProfile;
use App\Livewire\PatientDashboard;
use App\Livewire\PatientForgotPassword;
use App\Livewire\PatientLogin;
use App\Livewire\PatientRegister;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class PatientPortalTest extends TestCase
{
    use RefreshDatabase;

    private function createApprovedDoctor(): array
    {
        $docUser = User::create([
            'name' => 'Dr. Imran Qazi',
            'email' => 'imran@clinic.pk',
            'password' => Hash::make('secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $docUser->id,
            'full_name' => 'Dr. Imran Qazi',
            'slug' => Doctor::generateUniqueSlug('Dr. Imran Qazi'),
            'email' => 'imran@clinic.pk',
            'phone' => '+92 300 7654321',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-9001',
            'city' => 'Islamabad',
            'clinic_name' => 'Margalla Care',
            'clinic_address' => 'F-7 Markaz, Islamabad',
            'areas_of_practice' => 'Allergies & Sinusitis',
            'application_status' => 'approved',
            'nch_verification_status' => 'verified',
        ]);

        return [$docUser, $doctor];
    }

    private function createPatient(string $email = 'patientA@example.pk', string $name = 'Patient A'): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'phone' => '03001234567',
            'password' => Hash::make('PatientPass123'),
            'role' => 'patient',
        ]);
    }

    public function test_patient_registration_enforces_patient_role_and_email_uniqueness(): void
    {
        Livewire::test(PatientRegister::class)
            ->set('name', 'Fatima Ali')
            ->set('email', 'fatima@example.pk')
            ->set('phone', '03211234567')
            ->set('password', 'Password123')
            ->set('password_confirmation', 'Password123')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('patient.dashboard'));

        $user = User::where('email', 'fatima@example.pk')->firstOrFail();
        $this->assertSame('patient', $user->role);
        $this->assertTrue(Hash::check('Password123', $user->password));

        auth()->logout();

        Livewire::test(PatientRegister::class)
            ->set('name', 'Duplicate')
            ->set('email', 'fatima@example.pk')
            ->set('phone', '03211234567')
            ->set('password', 'Password123')
            ->set('password_confirmation', 'Password123')
            ->call('register')
            ->assertHasErrors(['email']);
    }

    public function test_patient_login_logout_and_rate_limiting(): void
    {
        $patient = $this->createPatient();

        Livewire::test(PatientLogin::class)
            ->set('email', $patient->email)
            ->set('password', 'PatientPass123')
            ->call('login')
            ->assertRedirect(route('patient.dashboard'));

        $this->actingAs($patient);
        Livewire::test(PatientDashboard::class)
            ->call('logout')
            ->assertRedirect(route('patient.login'));

        $this->assertGuest();

        $login = Livewire::test(PatientLogin::class)
            ->set('email', 'missing@example.pk')
            ->set('password', 'wrong');

        for ($i = 0; $i < 5; $i++) {
            $login->call('login')
                ->assertSet('errorMessage', 'Invalid credentials or insufficient permissions.');
        }

        $login->call('login');
        $this->assertStringContainsString('Too many login attempts', $login->get('errorMessage'));
    }

    public function test_role_isolation_blocks_cross_portal_access(): void
    {
        $this->get('/patient/dashboard')->assertRedirect(route('patient.login'));

        $patient = $this->createPatient();
        [$docUser, $doctor] = $this->createApprovedDoctor();
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
        ]);

        // Admin and Doctor cannot access Patient dashboard
        $this->actingAs($admin)->get('/patient/dashboard')->assertForbidden();
        $this->actingAs($docUser)->get('/patient/dashboard')->assertForbidden();

        // Patient cannot access Admin or Doctor dashboards
        $this->actingAs($patient)->get('/admin')->assertForbidden();
        $this->actingAs($patient)->get('/doctor/dashboard')->assertForbidden();

        // Patient can access Patient dashboard
        $this->actingAs($patient)->get('/patient/dashboard')->assertOk();
    }

    public function test_patient_ownership_and_appointment_status_lifecycle(): void
    {
        Mail::fake();

        [$docUser, $doctor] = $this->createApprovedDoctor();
        $patientA = $this->createPatient('a@example.pk', 'Patient A');
        $patientB = $this->createPatient('b@example.pk', 'Patient B');

        // Patient A books appointment via DoctorProfile
        $this->actingAs($patientA);
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('preferred_date', now()->addDays(2)->format('Y-m-d'))
            ->call('submitAppointment')
            ->assertHasNoErrors();

        $apptA = Appointment::where('user_id', $patientA->id)->firstOrFail();

        // Patient A sees Pending status
        Livewire::test(PatientDashboard::class)
            ->assertSee('Dr. Imran Qazi')
            ->assertSee('Pending');

        // Patient A cannot confirm their own appointment
        $this->assertFalse(method_exists(PatientDashboard::class, 'confirmAppointment'));

        // Patient B cannot view or cancel Patient A's appointment
        $this->actingAs($patientB);
        Livewire::test(PatientDashboard::class)
            ->assertDontSee('Dr. Imran Qazi')
            ->call('viewAppointment', $apptA->id)
            ->assertNotFound();

        Livewire::test(PatientDashboard::class)
            ->call('cancelAppointment', $apptA->id)
            ->assertNotFound();

        // Doctor confirms Patient A's appointment
        $this->actingAs($docUser);
        Livewire::test(DoctorDashboard::class)
            ->call('updateAppointmentStatus', $apptA->id, 'confirmed');

        // Patient A sees Confirmed and can cancel future appointment
        $this->actingAs($patientA);
        Livewire::test(PatientDashboard::class)
            ->assertSee('Confirmed')
            ->call('cancelAppointment', $apptA->id)
            ->assertSee('Cancelled');

        $this->assertSame('cancelled', $apptA->fresh()->status);
    }

    public function test_patient_profile_update_email_uniqueness_and_password_change(): void
    {
        $patientA = $this->createPatient('a@example.pk', 'Patient A');
        $this->createPatient('b@example.pk', 'Patient B');

        $this->actingAs($patientA);

        Livewire::test(PatientDashboard::class)
            ->set('name', 'Patient A Updated')
            ->set('phone', '03339876543')
            ->set('email', 'b@example.pk')
            ->call('updateProfile')
            ->assertHasErrors(['email']);

        Livewire::test(PatientDashboard::class)
            ->set('name', 'Patient A Updated')
            ->set('phone', '03339876543')
            ->set('email', 'a-new@example.pk')
            ->call('updateProfile')
            ->assertHasNoErrors();

        $patientA->refresh();
        $this->assertSame('Patient A Updated', $patientA->name);
        $this->assertSame('a-new@example.pk', $patientA->email);

        Livewire::test(PatientDashboard::class)
            ->set('current_password', 'WrongPass')
            ->set('new_password', 'NewPass123')
            ->set('new_password_confirmation', 'NewPass123')
            ->call('updatePassword')
            ->assertHasErrors(['current_password']);

        Livewire::test(PatientDashboard::class)
            ->set('current_password', 'PatientPass123')
            ->set('new_password', 'NewPass123')
            ->set('new_password_confirmation', 'NewPass123')
            ->call('updatePassword')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('NewPass123', $patientA->fresh()->password));
    }

    public function test_patient_forgot_password_shows_safe_generic_confirmation(): void
    {
        Livewire::test(PatientForgotPassword::class)
            ->set('email', 'anyone@example.pk')
            ->call('sendResetLink')
            ->assertHasNoErrors()
            ->assertSet('linkSent', true);
    }
}
