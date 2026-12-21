<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Livewire\PatientDashboard;
use App\Models\ClinicPayment;
use App\Models\Doctor;
use App\Models\Prescription;
use App\Models\User;
use App\Support\PortalNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PortalNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_specific_dashboard_urls_and_safe_back_fallbacks(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $staffUser = User::factory()->create(['role' => 'staff']);
        $patient = User::factory()->create(['role' => 'patient']);

        $this->assertSame(route('admin.dashboard'), PortalNavigation::dashboardUrlFor($admin));
        $this->assertSame(route('doctor.dashboard'), PortalNavigation::dashboardUrlFor($doctorUser));
        $this->assertSame(route('doctor.dashboard'), PortalNavigation::dashboardUrlFor($staffUser));
        $this->assertSame(route('patient.dashboard'), PortalNavigation::dashboardUrlFor($patient));
        $this->assertSame(route('home'), PortalNavigation::dashboardUrlFor(null));

        // External, javascript:, and login referrers fall back safely to user's own dashboard
        $this->assertSame(
            route('patient.dashboard'),
            PortalNavigation::safeBackUrl($patient, 'https://evil.example.com/phishing')
        );
        $this->assertSame(
            route('doctor.dashboard'),
            PortalNavigation::safeBackUrl($doctorUser, 'javascript:alert(1)')
        );
        $this->assertSame(
            route('admin.dashboard'),
            PortalNavigation::safeBackUrl($admin, url('/admin/login'))
        );

        // Cross-portal referrers are blocked and fall back to user's own dashboard
        $this->assertSame(
            route('patient.dashboard'),
            PortalNavigation::safeBackUrl($patient, url('/admin'))
        );
        $this->assertSame(
            route('patient.dashboard'),
            PortalNavigation::safeBackUrl($patient, url('/doctor/dashboard'))
        );
        $this->assertSame(
            route('doctor.dashboard'),
            PortalNavigation::safeBackUrl($doctorUser, url('/admin'))
        );
        $this->assertSame(
            route('admin.dashboard'),
            PortalNavigation::safeBackUrl($admin, url('/patient/dashboard'))
        );
    }

    public function test_portals_render_breadcrumbs_dashboard_shortcut_and_back_navigation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'full_name' => 'Dr. Nav Test',
            'slug' => 'dr-nav-' . $doctorUser->id,
            'email' => $doctorUser->email,
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-NAV-1',
            'city' => 'Karachi',
            'clinic_name' => 'Nav Clinic',
            'clinic_address' => 'Clifton',
            'areas_of_practice' => 'General',
            'application_status' => 'approved',
        ]);

        // Admin portal breadcrumbs
        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)
            ->set('activeTab', 'appointments')
            ->assertSee('Dashboard')
            ->assertSee('Appointments')
            ->assertSee('Back');

        // Doctor portal breadcrumbs
        $this->actingAs($doctorUser);
        Livewire::test(DoctorDashboard::class)
            ->set('activeTab', 'finance')
            ->assertSee('Dashboard')
            ->assertSee('Clinic Finance')
            ->assertSee('Back');

        // Patient portal breadcrumbs
        $this->actingAs($patient);
        Livewire::test(PatientDashboard::class)
            ->set('activeTab', 'history')
            ->assertSee('Dashboard')
            ->assertSee('Appointment History')
            ->assertSee('Back');

        // Public Doctor Profile breadcrumbs & back link
        $this->get(route('doctors.show', $doctor->slug))
            ->assertOk()
            ->assertSee('Find a Doctor')
            ->assertSee('Dr. Nav Test')
            ->assertSee('Back');
    }

    public function test_direct_access_to_print_pages_without_history_uses_safe_role_fallback(): void
    {
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'full_name' => 'Dr. Print Nav',
            'slug' => 'dr-print-' . $doctorUser->id,
            'email' => $doctorUser->email,
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-PN-1',
            'city' => 'Lahore',
            'clinic_name' => 'Print Clinic',
            'clinic_address' => 'Gulberg',
            'areas_of_practice' => 'General',
            'application_status' => 'approved',
        ]);

        $rx = Prescription::create([
            'doctor_id' => $doctor->id,
            'patient_user_id' => $patient->id,
            'patient_name' => $patient->name,
            'prescription_date' => now()->toDateString(),
            'items' => [['medicine' => 'Arnica', 'potency' => '30C', 'dosage' => '5 drops']],
        ]);

        $payment = ClinicPayment::create([
            'doctor_id' => $doctor->id,
            'patient_user_id' => $patient->id,
            'patient_name' => $patient->name,
            'receipt_number' => 'HC-NAV-101',
            'total_fee' => 2000,
            'amount_paid' => 2000,
            'remaining_balance' => 0,
            'status' => 'paid',
            'payment_method' => 'Cash',
            'payment_date' => now()->toDateString(),
        ]);

        // Direct patient access (no browser history) -> links to patient.dashboard
        $this->actingAs($patient)
            ->get(route('prescriptions.print', $rx))
            ->assertOk()
            ->assertSee(route('patient.dashboard'), false)
            ->assertSee('Prescription #' . $rx->id);

        // Direct doctor access (no browser history) -> links to doctor.dashboard
        $this->actingAs($doctorUser)
            ->get(route('clinic.receipts.print', $payment))
            ->assertOk()
            ->assertSee(route('doctor.dashboard'), false)
            ->assertSee('Receipt HC-NAV-101');
    }

    public function test_unsaved_form_warning_script_is_included_in_layout(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('beforeunload', false)
            ->assertSee('You have unsaved changes. Leave this page without saving?', false);
    }
}
