<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Livewire\PatientDashboard;
use App\Models\Appointment;
use App\Models\ClinicExpense;
use App\Models\ClinicFinanceAuditLog;
use App\Models\ClinicPayment;
use App\Models\Doctor;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ClinicFinanceTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorUser(string $email = 'doc1@example.com', string $name = 'Dr. One'): array
    {
        $user = User::factory()->create([
            'name' => $name,
            'email' => $email,
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . $user->id,
            'email' => $email,
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-' . $user->id,
            'city' => 'Lahore',
            'clinic_name' => 'Lahore Homeo Clinic',
            'clinic_address' => 'Main Boulevard',
            'areas_of_practice' => 'General Homeopathy',
            'consultation_fee' => 2000,
            'application_status' => 'approved',
        ]);

        return [$user, $doctor];
    }

    public function test_doctor_can_record_partial_and_full_payments_with_auto_balance_and_audit_log(): void
    {
        [$docUser, $doctor] = $this->createDoctorUser();
        $patient = User::factory()->create(['role' => 'patient', 'name' => 'Ali Khan']);

        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'patient_name' => 'Ali Khan',
            'patient_phone' => '03001234567',
            'patient_email' => $patient->email,
            'preferred_date' => now()->toDateString(),
            'preferred_time' => '10:00 AM',
            'status' => 'confirmed',
        ]);

        $this->actingAs($docUser);

        Livewire::test(DoctorDashboard::class)
            ->set('payAppointmentId', $appt->id)
            ->set('payTotalFee', '3000')
            ->set('payAmountPaid', '1200')
            ->set('payMethod', 'JazzCash')
            ->set('payTransactionRef', 'JC-1001')
            ->set('payDate', now()->toDateString())
            ->call('recordClinicPayment')
            ->assertHasNoErrors();

        $payment = ClinicPayment::firstOrFail();
        $this->assertSame($doctor->id, $payment->doctor_id);
        $this->assertSame($patient->id, $payment->patient_user_id);
        $this->assertSame('partially_paid', $payment->status);
        $this->assertEquals(1800.00, (float) $payment->remaining_balance);
        $this->assertSame('JazzCash', $payment->payment_method);

        Livewire::test(DoctorDashboard::class)
            ->call('addPaymentInstallment', $payment->id, 1800, 'Cash')
            ->assertHasNoErrors();

        $payment->refresh();
        $this->assertSame('paid', $payment->status);
        $this->assertEquals(3000.00, (float) $payment->amount_paid);
        $this->assertEquals(0.00, (float) $payment->remaining_balance);
        $this->assertSame(2, ClinicFinanceAuditLog::where('record_id', $payment->id)->count());
    }

    public function test_invalid_payment_amounts_and_overpayments_are_rejected(): void
    {
        [$docUser, $doctor] = $this->createDoctorUser();
        $this->actingAs($docUser);

        Livewire::test(DoctorDashboard::class)
            ->set('payPatientName', 'Test Patient')
            ->set('payTotalFee', '1000')
            ->set('payAmountPaid', '1500')
            ->set('payMethod', 'Cash')
            ->set('payDate', now()->toDateString())
            ->call('recordClinicPayment')
            ->assertHasErrors(['payAmountPaid']);

        Livewire::test(DoctorDashboard::class)
            ->set('payPatientName', 'Test Patient')
            ->set('payTotalFee', '-500')
            ->set('payAmountPaid', '0')
            ->set('payMethod', 'Cash')
            ->set('payDate', now()->toDateString())
            ->call('recordClinicPayment')
            ->assertHasErrors(['payTotalFee']);

        $this->assertSame(0, ClinicPayment::count());
    }

    public function test_expense_creation_and_cross_doctor_isolation(): void
    {
        [$docUserA, $doctorA] = $this->createDoctorUser('doca@example.com', 'Dr. A');
        [$docUserB, $doctorB] = $this->createDoctorUser('docb@example.com', 'Dr. B');

        $this->actingAs($docUserA);
        Livewire::test(DoctorDashboard::class)
            ->set('expenseTitle', 'Clinic Rent April')
            ->set('expenseCategory', 'Clinic Rent')
            ->set('expenseAmount', '25000')
            ->set('expenseDate', now()->toDateString())
            ->set('expenseMethod', 'Bank Transfer')
            ->call('saveClinicExpense')
            ->assertHasNoErrors();

        $expense = ClinicExpense::firstOrFail();
        $this->assertSame($doctorA->id, $expense->doctor_id);

        // Doctor B cannot delete Doctor A's expense
        $this->actingAs($docUserB);
        Livewire::test(DoctorDashboard::class)
            ->call('deleteClinicExpense', $expense->id)
            ->assertNotFound();

        $this->assertDatabaseHas('clinic_expenses', ['id' => $expense->id]);
    }

    public function test_financial_report_calculations_distinguish_billed_received_outstanding_and_net(): void
    {
        [$docUser, $doctor] = $this->createDoctorUser();
        $today = now()->toDateString();

        ClinicPayment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'P1',
            'receipt_number' => 'HC-TEST-001',
            'total_fee' => 2000,
            'amount_paid' => 2000,
            'remaining_balance' => 0,
            'status' => 'paid',
            'payment_method' => 'Cash',
            'payment_date' => $today,
        ]);

        ClinicPayment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'P2',
            'receipt_number' => 'HC-TEST-002',
            'total_fee' => 3000,
            'amount_paid' => 1000,
            'remaining_balance' => 2000,
            'status' => 'partially_paid',
            'payment_method' => 'Easypaisa',
            'payment_date' => $today,
        ]);

        ClinicExpense::create([
            'doctor_id' => $doctor->id,
            'title' => 'Utilities',
            'category' => 'Utilities',
            'amount' => 500,
            'expense_date' => $today,
            'payment_method' => 'Cash',
        ]);

        $this->actingAs($docUser);

        Livewire::test(DoctorDashboard::class)
            ->set('reportPeriod', 'daily')
            ->assertViewHas('financeReport', function (array $report) {
                return (float) $report['total_consultation_fees'] === 5000.0
                    && (float) $report['total_amount_received'] === 3000.0
                    && (float) $report['outstanding_balances'] === 2000.0
                    && (float) $report['total_expenses'] === 500.0
                    && (float) $report['net_clinic_income'] === 2500.0
                    && $report['paid_consultations_count'] === 1
                    && $report['pending_payments_count'] === 1;
            });
    }

    public function test_receipt_access_permissions_and_patient_isolation(): void
    {
        [$docUserA, $doctorA] = $this->createDoctorUser('doca@example.com', 'Dr. A');
        [$docUserB, $doctorB] = $this->createDoctorUser('docb@example.com', 'Dr. B');
        $patientA = User::factory()->create(['role' => 'patient', 'name' => 'Patient A']);
        $patientB = User::factory()->create(['role' => 'patient', 'name' => 'Patient B']);
        $admin = User::factory()->create(['role' => 'admin']);

        $payment = ClinicPayment::create([
            'doctor_id' => $doctorA->id,
            'patient_user_id' => $patientA->id,
            'patient_name' => 'Patient A',
            'receipt_number' => 'HC-SEC-100',
            'total_fee' => 2500,
            'amount_paid' => 2500,
            'remaining_balance' => 0,
            'status' => 'paid',
            'payment_method' => 'Cash',
            'payment_date' => now()->toDateString(),
        ]);

        $otherPayment = ClinicPayment::create([
            'doctor_id' => $doctorB->id,
            'patient_user_id' => $patientB->id,
            'patient_name' => 'Patient B',
            'receipt_number' => 'HC-SEC-200',
            'total_fee' => 1500,
            'amount_paid' => 1500,
            'remaining_balance' => 0,
            'status' => 'paid',
            'payment_method' => 'Cash',
            'payment_date' => now()->toDateString(),
        ]);

        // Owning doctor allowed
        $this->actingAs($docUserA)
            ->get(route('clinic.receipts.print', $payment))
            ->assertOk()
            ->assertSee('HC-SEC-100');

        // Owning patient allowed
        $this->actingAs($patientA)
            ->get(route('clinic.receipts.print', $payment))
            ->assertOk()
            ->assertSee('HC-SEC-100');

        // Other doctor, other patient, admin forbidden
        $this->actingAs($docUserB)->get(route('clinic.receipts.print', $payment))->assertForbidden();
        $this->actingAs($patientB)->get(route('clinic.receipts.print', $payment))->assertForbidden();
        $this->actingAs($admin)->get(route('clinic.receipts.print', $payment))->assertForbidden();

        // PatientDashboard only shows Patient A's payments
        $this->actingAs($patientA);
        Livewire::test(PatientDashboard::class)
            ->assertViewHas('myPayments', function ($payments) use ($payment, $otherPayment) {
                return $payments->contains('id', $payment->id) && !$payments->contains('id', $otherPayment->id);
            });
    }

    public function test_super_admin_keeps_platform_subscription_revenue_separate_from_clinic_revenue(): void
    {
        [$docUser, $doctor] = $this->createDoctorUser();
        $admin = User::factory()->create(['role' => 'admin']);

        $plan = SubscriptionPlan::create([
            'name' => 'Pro Plan',
            'slug' => 'pro-plan',
            'price_pkr' => 5000,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        SubscriptionPayment::create([
            'doctor_id' => $doctor->id,
            'subscription_plan_id' => $plan->id,
            'amount_pkr' => 5000,
            'payment_method' => 'Bank Transfer',
            'transaction_reference' => 'SUB-900',
            'proof_path' => 'payment_proofs/sample.pdf',
            'proof_original_name' => 'sample.pdf',
            'status' => 'approved',
        ]);

        ClinicPayment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Clinic Patient',
            'receipt_number' => 'HC-ADM-001',
            'total_fee' => 12000,
            'amount_paid' => 12000,
            'remaining_balance' => 0,
            'status' => 'paid',
            'payment_method' => 'Cash',
            'payment_date' => now()->toDateString(),
        ]);

        $this->actingAs($admin);

        Livewire::test(AdminDashboard::class)
            ->assertViewHas('revenueStats', function (array $stats) {
                return $stats['total_revenue_pkr'] === 5000;
            })
            ->assertViewHas('doctorClinicAggregateStats', function (array $agg) {
                return (float) $agg['total_clinic_collections'] === 12000.0;
            });
    }
}
