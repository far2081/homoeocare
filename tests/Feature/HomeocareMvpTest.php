<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\AdminLogin;
use App\Livewire\ContactPage;
use App\Livewire\DoctorDirectory;
use App\Livewire\DoctorProfile;
use App\Livewire\DoctorRegistration;
use App\Models\Doctor;
use App\Models\User;
use Database\Seeders\HomeocareSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HomeocareMvpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(HomeocareSeeder::class);
    }

    public function test_all_public_routes_return_ok(): void
    {
        $doctor = Doctor::where('application_status', 'approved')->firstOrFail();

        $this->get('/')->assertOk()->assertSee('HOMEOCARE');
        $this->get('/doctors')->assertOk()->assertSee('Find a Homeopathic Doctor');
        $this->get('/doctors/' . $doctor->slug)->assertOk()->assertSee($doctor->full_name);
        $this->get('/clinics')->assertOk()->assertSee('Clinics & Medical Centers');
        $this->get('/stores')->assertOk()->assertSee('Homeopathic Medical Stores');
        $this->get('/register-doctor')->assertOk()->assertSee('Join HOMEOCARE Pakistan as a Doctor');
        $this->get('/about')->assertOk()->assertSee('About HOMEOCARE Pakistan');
        $this->get('/contact')->assertOk()->assertSee('Contact HOMEOCARE Pakistan');
        $this->get('/admin/login')->assertOk()->assertSee('Admin Portal Login');
    }

    public function test_doctor_directory_filters_by_city_and_search(): void
    {
        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Lahore')
            ->assertSee('Dr. Ayesha Siddiqui')
            ->assertDontSee('Dr. Tariq Mahmood Qureshi');

        Livewire::test(DoctorDirectory::class)
            ->set('search', 'Margalla')
            ->assertSee('Dr. Kamran Haider');
    }

    public function test_doctor_registration_creates_pending_unverified_doctor(): void
    {
        Livewire::test(DoctorRegistration::class)
            ->set('full_name', 'Dr. Nadia Khan')
            ->set('email', 'nadia.khan@example.pk')
            ->set('password', 'secret1234')
            ->set('phone', '03001122334')
            ->set('qualification', 'BHMS (Lahore)')
            ->set('nch_registration_number', 'NCH-99887')
            ->set('city', 'Lahore')
            ->set('clinic_name', 'Nadia Homeo Clinic')
            ->set('clinic_address', 'Model Town Link Road, Lahore')
            ->set('areas_of_practice', 'Skin & Eczema, Pediatric Care')
            ->call('register')
            ->assertHasNoErrors()
            ->assertSet('registered', true);

        $doctor = Doctor::where('email', 'nadia.khan@example.pk')->firstOrFail();
        $this->assertSame('pending', $doctor->application_status);
        $this->assertSame('unverified', $doctor->nch_verification_status);
        $this->assertFalse($doctor->is_demo);
    }

    public function test_admin_can_login_and_approve_without_auto_verifying_nch(): void
    {
        Livewire::test(AdminLogin::class)
            ->set('email', 'admin@homeocare.pk')
            ->set('password', 'password123')
            ->call('login')
            ->assertRedirect(route('admin.dashboard'));

        $admin = User::where('email', 'admin@homeocare.pk')->firstOrFail();
        $pendingDoctor = Doctor::where('application_status', 'pending')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminDashboard::class)
            ->call('approveDoctor', $pendingDoctor->id)
            ->assertHasNoErrors();

        $pendingDoctor->refresh();
        $this->assertSame('approved', $pendingDoctor->application_status);
        $this->assertSame('unverified', $pendingDoctor->nch_verification_status);

        Livewire::test(AdminDashboard::class)
            ->call('updateNchVerification', $pendingDoctor->id, 'verified');

        $pendingDoctor->refresh();
        $this->assertSame('verified', $pendingDoctor->nch_verification_status);
    }

    public function test_patient_can_submit_appointment_and_contact_message(): void
    {
        $doctor = Doctor::where('application_status', 'approved')->firstOrFail();

        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('patient_name', 'Usman Ali')
            ->set('patient_phone', '03211234567')
            ->set('preferred_date', now()->addDays(2)->format('Y-m-d'))
            ->call('submitAppointment')
            ->assertHasNoErrors()
            ->assertSet('appointmentSubmitted', true);

        Livewire::test(ContactPage::class)
            ->set('name', 'Sara Tariq')
            ->set('email', 'sara@example.pk')
            ->set('subject', 'Clinic Listing Inquiry')
            ->set('message', 'We would like to list our homeopathic medical center in Islamabad.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);
    }
}
