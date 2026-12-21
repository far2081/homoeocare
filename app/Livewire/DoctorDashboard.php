<?php

namespace App\Livewire;

use App\Mail\AppointmentStatusMail;
use App\Mail\NchVerificationStatusMail;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\DoctorReview;
use App\Models\DoctorUnavailability;
use App\Models\DoctorVerificationDocument;
use App\Models\PaymentMethod;
use App\Models\PlatformSetting;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Services\SubscriptionService;
use Carbon\Carbon;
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

    public string $activeTab = 'appointments'; // appointments, availability, profile, verification, reviews, subscription
    public string $scheduleView = 'all'; // all, today, daily, weekly, upcoming
    public string $scheduleDate = '';
    public string $flashMessage = '';
    public string $errorMessage = '';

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

    // Availability form fields
    public ?int $editingAvailabilityId = null;
    public int $avail_day_of_week = 1;
    public string $avail_start_time = '16:00';
    public string $avail_end_time = '20:00';
    public int $avail_slot_duration = 30;
    public int $avail_break_minutes = 0;
    public ?int $avail_max_appointments = null;

    // Unavailable date / holiday fields
    public string $unavailable_date = '';
    public string $unavailable_reason = '';

    // NCH Verification submission fields
    public string $nch_registration_number = '';
    public $nch_certificate = null;
    public $qualification_certificate = null;
    public $supporting_document = null;

    // Subscription payment submission fields
    public ?int $selectedPlanId = null;
    public string $selectedPaymentMethod = '';
    public string $transactionReference = '';
    public $paymentProof = null;

    public function mount(): void
    {
        $user = Auth::user();
        $doctor = $user->doctor;

        if (!$doctor) {
            abort(404, 'Doctor profile not found for this account.');
        }

        $this->doctor = $doctor;
        $this->scheduleDate = now(config('app.timezone', 'UTC'))->format('Y-m-d');
        $this->unavailable_date = now(config('app.timezone', 'UTC'))->addDay()->format('Y-m-d');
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

    public function saveAvailability(): void
    {
        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before configuring booking availability.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'custom_availability')) {
            $this->errorMessage = 'An active subscription is required to manage custom availability. Please renew your plan.';
            return;
        }

        $validated = $this->validate([
            'avail_day_of_week' => 'required|integer|min:0|max:6',
            'avail_start_time' => 'required|date_format:H:i',
            'avail_end_time' => 'required|date_format:H:i|after:avail_start_time',
            'avail_slot_duration' => 'required|integer|in:15,20,30,45,60',
            'avail_break_minutes' => 'required|integer|min:0|max:60',
            'avail_max_appointments' => 'nullable|integer|min:1|max:100',
        ], [
            'avail_end_time.after' => 'End time must be after start time.',
            'avail_slot_duration.in' => 'Consultation duration must be 15, 20, 30, 45, or 60 minutes.',
        ]);

        // Prevent overlapping schedule on the same day
        $overlap = DoctorAvailability::where('doctor_id', $this->doctor->id)
            ->where('day_of_week', $validated['avail_day_of_week'])
            ->when($this->editingAvailabilityId, fn ($q) => $q->where('id', '!=', $this->editingAvailabilityId))
            ->where('start_time', '<', $validated['avail_end_time'])
            ->where('end_time', '>', $validated['avail_start_time'])
            ->exists();

        if ($overlap) {
            $this->addError('avail_start_time', 'This time range overlaps with an existing schedule on the selected day.');
            return;
        }

        $payload = [
            'doctor_id' => $this->doctor->id,
            'day_of_week' => $validated['avail_day_of_week'],
            'start_time' => $validated['avail_start_time'],
            'end_time' => $validated['avail_end_time'],
            'slot_duration_minutes' => $validated['avail_slot_duration'],
            'break_minutes' => $validated['avail_break_minutes'],
            'max_appointments' => $validated['avail_max_appointments'],
            'is_active' => true,
        ];

        if ($this->editingAvailabilityId) {
            $avail = DoctorAvailability::where('id', $this->editingAvailabilityId)
                ->where('doctor_id', $this->doctor->id)
                ->firstOrFail();
            $avail->update($payload);
            $this->flashMessage = 'Availability schedule updated.';
        } else {
            DoctorAvailability::create($payload);
            $this->flashMessage = 'Availability schedule added.';
        }

        $this->cancelEditAvailability();
    }

    public function editAvailability(int $id): void
    {
        $avail = DoctorAvailability::where('id', $id)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $this->editingAvailabilityId = $avail->id;
        $this->avail_day_of_week = $avail->day_of_week;
        $this->avail_start_time = $avail->start_time;
        $this->avail_end_time = $avail->end_time;
        $this->avail_slot_duration = $avail->slot_duration_minutes;
        $this->avail_break_minutes = $avail->break_minutes;
        $this->avail_max_appointments = $avail->max_appointments;
    }

    public function cancelEditAvailability(): void
    {
        $this->editingAvailabilityId = null;
        $this->avail_start_time = '16:00';
        $this->avail_end_time = '20:00';
        $this->avail_slot_duration = 30;
        $this->avail_break_minutes = 0;
        $this->avail_max_appointments = null;
    }

    public function toggleAvailability(int $id): void
    {
        $avail = DoctorAvailability::where('id', $id)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();
        $avail->update(['is_active' => !$avail->is_active]);
    }

    public function deleteAvailability(int $id): void
    {
        DoctorAvailability::where('id', $id)
            ->where('doctor_id', $this->doctor->id)
            ->delete();
        $this->flashMessage = 'Availability schedule removed.';
    }

    public function addUnavailability(): void
    {
        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before managing clinic holidays.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'custom_availability')) {
            $this->errorMessage = 'An active subscription is required to manage clinic holidays. Please renew your plan.';
            return;
        }

        $validated = $this->validate([
            'unavailable_date' => 'required|date|after_or_equal:today',
            'unavailable_reason' => 'nullable|string|max:150',
        ]);

        DoctorUnavailability::updateOrCreate(
            [
                'doctor_id' => $this->doctor->id,
                'unavailable_date' => $validated['unavailable_date'],
            ],
            [
                'reason' => $validated['unavailable_reason'] ?: 'Clinic Closed / Unavailable',
            ]
        );

        $this->unavailable_reason = '';
        $this->flashMessage = 'Unavailable date / holiday saved.';
    }

    public function removeUnavailability(int $id): void
    {
        DoctorUnavailability::where('id', $id)
            ->where('doctor_id', $this->doctor->id)
            ->delete();
        $this->flashMessage = 'Unavailable date removed.';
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
        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before managing patient appointments.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'appointment_management')) {
            $this->errorMessage = 'An active subscription is required to manage appointment statuses. Please renew your plan.';
            return;
        }

        if (!in_array($status, ['confirmed', 'completed', 'cancelled'], true)) {
            return;
        }

        $appointment = Appointment::where('id', $appointmentId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        if ($appointment->status === $status) {
            return;
        }

        if ($status === 'completed' && $appointment->status !== 'confirmed') {
            return;
        }

        $updateData = ['status' => $status];
        if ($status === 'cancelled') {
            $updateData['active_slot_key'] = null;
        }

        $appointment->update($updateData);

        if (in_array($status, ['confirmed', 'cancelled'], true) && !empty($appointment->patient_email) && PlatformSetting::isEnabled('notify_appointment_status')) {
            try {
                Mail::to($appointment->patient_email)->send(new AppointmentStatusMail($appointment->load('doctor')));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "Appointment for {$appointment->patient_name} marked as {$status}.";
    }

    public function startTrial(int $planId): void
    {
        $plan = SubscriptionPlan::where('id', $planId)->where('status', 'active')->firstOrFail();
        $service = app(SubscriptionService::class);

        if (!$service->canStartTrial($this->doctor, $plan)) {
            $this->errorMessage = 'You are not eligible for a free trial on this plan.';
            return;
        }

        $sub = $service->activateTrial($this->doctor, $plan);
        if (!$sub) {
            $this->errorMessage = 'Unable to activate free trial.';
            return;
        }

        $this->errorMessage = '';
        $this->flashMessage = "Free {$plan->trial_days}-day trial activated for {$plan->name}.";
    }

    public function submitSubscriptionPayment(): void
    {
        $this->errorMessage = '';

        $validated = $this->validate([
            'selectedPlanId' => 'required|integer|exists:subscription_plans,id',
            'selectedPaymentMethod' => 'required|string|max:80',
            'transactionReference' => 'required|string|min:4|max:120',
            'paymentProof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ], [
            'selectedPlanId.required' => 'Please select a subscription plan.',
            'paymentProof.required' => 'Please upload your payment receipt or screenshot (PDF, JPG, or PNG).',
        ]);

        $plan = SubscriptionPlan::where('id', $validated['selectedPlanId'])
            ->where('status', 'active')
            ->firstOrFail();

        $duplicatePending = SubscriptionPayment::where('doctor_id', $this->doctor->id)
            ->where('status', 'pending')
            ->where(function ($q) use ($plan, $validated) {
                $q->where('subscription_plan_id', $plan->id)
                  ->orWhere('transaction_reference', trim($validated['transactionReference']));
            })
            ->exists();

        if ($duplicatePending) {
            $this->errorMessage = 'A pending payment request with this plan or transaction reference already exists.';
            return;
        }

        app(SubscriptionService::class)->submitPayment(
            $this->doctor,
            $plan,
            $validated['selectedPaymentMethod'],
            $validated['transactionReference'],
            $this->paymentProof
        );

        $this->reset(['transactionReference', 'paymentProof']);
        $this->flashMessage = 'Payment request submitted for administrator verification.';
    }

    public function dismissOnboarding(): void
    {
        $this->doctor->update(['onboarding_dismissed' => true]);
        $this->doctor->refresh();
    }

    public function reopenOnboarding(): void
    {
        $this->doctor->update(['onboarding_dismissed' => false]);
        $this->doctor->refresh();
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
        $tz = config('app.timezone', 'UTC');
        $today = Carbon::now($tz)->toDateString();

        $apptQuery = $this->doctor->appointments();

        match ($this->scheduleView) {
            'today' => $apptQuery->whereDate('preferred_date', $today),
            'daily' => $apptQuery->whereDate('preferred_date', $this->scheduleDate ?: $today),
            'weekly' => $apptQuery->whereBetween('preferred_date', [
                Carbon::parse($this->scheduleDate ?: $today, $tz)->startOfWeek()->toDateString(),
                Carbon::parse($this->scheduleDate ?: $today, $tz)->endOfWeek()->toDateString(),
            ]),
            'upcoming' => $apptQuery->whereDate('preferred_date', '>=', $today)->where('status', '!=', 'cancelled'),
            default => null,
        };

        $appointments = $apptQuery->orderBy('preferred_date')->orderBy('slot_start_time')->get();
        $todayCount = $this->doctor->appointments()->whereDate('preferred_date', $today)->where('status', '!=', 'cancelled')->count();

        $availabilities = $this->doctor->availabilities()->orderBy('day_of_week')->orderBy('start_time')->get();
        $unavailabilities = $this->doctor->unavailabilities()->orderBy('unavailable_date')->get();
        $documents = $this->doctor->verificationDocuments()->latest()->get();
        $approvedReviews = DoctorReview::with('patient')
            ->where('doctor_id', $this->doctor->id)
            ->where('status', 'approved')
            ->latest()
            ->get();
        $totalReviews = $approvedReviews->count();
        $averageRating = $totalReviews > 0 ? round((float) $approvedReviews->avg('rating'), 1) : 0.0;
        $ratingDistribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $cnt = $approvedReviews->where('rating', $star)->count();
            $ratingDistribution[$star] = [
                'count' => $cnt,
                'percent' => $totalReviews > 0 ? (int) round(($cnt / $totalReviews) * 100) : 0,
            ];
        }
        $subService = app(SubscriptionService::class);
        $currentSubscription = $subService->getCurrentSubscription($this->doctor);
        $availablePlans = SubscriptionPlan::where('status', 'active')->orderBy('price_pkr')->get();
        $paymentMethods = PaymentMethod::where('is_active', true)->orderBy('id')->get();
        $paymentHistory = $this->doctor->subscriptionPayments()->with('plan')->latest()->get();
        $canCustomAvailability = $subService->canAccessFeature($this->doctor, 'custom_availability');
        $canManageAppointments = $subService->canAccessFeature($this->doctor, 'appointment_management');
        $canReviewsInsights = $subService->canAccessFeature($this->doctor, 'reviews_insights');

        if ($this->selectedPaymentMethod === '' && $paymentMethods->isNotEmpty()) {
            $this->selectedPaymentMethod = $paymentMethods->first()->name;
        }
        if ($this->selectedPlanId === null && $availablePlans->isNotEmpty()) {
            $this->selectedPlanId = $availablePlans->first()->id;
        }

        $onboardingSteps = [
            [
                'key' => 'profile',
                'label' => 'Complete Practice Profile (Bio & Fee)',
                'done' => !empty($this->doctor->bio) && $this->doctor->consultation_fee !== null,
                'tab' => 'profile',
            ],
            [
                'key' => 'nch',
                'label' => 'Submit NCH Verification Documents',
                'done' => $this->doctor->nch_verification_status !== 'unverified' || $documents->isNotEmpty(),
                'tab' => 'verification',
            ],
            [
                'key' => 'availability',
                'label' => 'Configure Weekly Availability',
                'done' => $availabilities->isNotEmpty(),
                'tab' => 'availability',
            ],
            [
                'key' => 'subscription',
                'label' => 'Review Subscription Plan',
                'done' => $this->doctor->subscriptions()->exists(),
                'tab' => 'subscription',
            ],
        ];
        $completedSteps = collect($onboardingSteps)->where('done', true)->count();
        $onboardingProgress = (int) round(($completedSteps / count($onboardingSteps)) * 100);

        if ($onboardingProgress === 100 && $this->doctor->onboarding_completed_at === null) {
            $this->doctor->update(['onboarding_completed_at' => now()]);
        }

        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala'];

        return view('livewire.doctor-dashboard', compact(
            'appointments',
            'todayCount',
            'availabilities',
            'unavailabilities',
            'documents',
            'approvedReviews',
            'totalReviews',
            'averageRating',
            'ratingDistribution',
            'currentSubscription',
            'availablePlans',
            'paymentMethods',
            'paymentHistory',
            'canCustomAvailability',
            'canManageAppointments',
            'canReviewsInsights',
            'onboardingSteps',
            'onboardingProgress',
            'cities'
        ));
    }
}
