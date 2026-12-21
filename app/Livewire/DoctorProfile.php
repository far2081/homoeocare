<?php

namespace App\Livewire;

use App\Mail\AppointmentRequestedMail;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Services\AppointmentSlotService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class DoctorProfile extends Component
{
    public Doctor $doctor;

    public bool $showAppointmentModal = false;
    public bool $appointmentSubmitted = false;

    public string $patient_name = '';
    public string $patient_phone = '';
    public string $patient_email = '';
    public string $preferred_date = '';
    public string $slot_start_time = '';
    public string $notes = '';
    public string $bookingError = '';
    public string $bookedSummary = '';

    public function mount(string $slug): void
    {
        $this->doctor = Doctor::where('slug', $slug)
            ->where('application_status', 'approved')
            ->firstOrFail();

        $this->preferred_date = now(config('app.timezone', 'UTC'))->addDay()->format('Y-m-d');
        $this->selectFirstAvailableSlot();

        if (Auth::check() && Auth::user()->role === 'patient') {
            $user = Auth::user();
            $this->patient_name = $user->name;
            $this->patient_phone = $user->phone ?? '';
            $this->patient_email = $user->email;
        }
    }

    public function updatedPreferredDate(): void
    {
        $this->bookingError = '';
        $this->selectFirstAvailableSlot();
    }

    protected function selectFirstAvailableSlot(): void
    {
        $slotData = app(AppointmentSlotService::class)->getSlotsForDate($this->doctor, $this->preferred_date);
        $this->slot_start_time = $slotData['available'][0]['start'] ?? '';
    }

    public function selectSlot(string $start): void
    {
        $this->slot_start_time = $start;
        $this->bookingError = '';
    }

    public function openAppointmentModal(): void
    {
        $this->appointmentSubmitted = false;
        $this->bookingError = '';
        $this->selectFirstAvailableSlot();
        $this->showAppointmentModal = true;
    }

    public function submitAppointment(): void
    {
        $this->bookingError = '';

        $validated = $this->validate([
            'patient_name' => 'required|string|min:2|max:120',
            'patient_phone' => 'required|string|min:7|max:30',
            'patient_email' => 'nullable|email|max:120',
            'preferred_date' => 'required|date|after_or_equal:today',
            'slot_start_time' => 'required|string|size:5',
            'notes' => 'nullable|string|max:500',
        ], [
            'slot_start_time.required' => 'Please select an available time slot.',
        ]);

        $slotService = app(AppointmentSlotService::class);
        $appointment = null;

        try {
            $appointment = DB::transaction(function () use ($validated, $slotService) {
                $lockedDoctor = Doctor::where('id', $this->doctor->id)->lockForUpdate()->firstOrFail();

                $slot = $slotService->findAvailableSlot(
                    $lockedDoctor,
                    $validated['preferred_date'],
                    $validated['slot_start_time']
                );

                if (!$slot) {
                    return null;
                }

                $activeSlotKey = $lockedDoctor->id . '|' . $validated['preferred_date'] . '|' . $slot['start'];

                return Appointment::create([
                    'doctor_id' => $lockedDoctor->id,
                    'user_id' => (Auth::check() && Auth::user()->role === 'patient') ? Auth::id() : null,
                    'patient_name' => $validated['patient_name'],
                    'patient_phone' => $validated['patient_phone'],
                    'patient_email' => $validated['patient_email'] ?: null,
                    'preferred_date' => $validated['preferred_date'],
                    'preferred_time' => $slot['label'],
                    'slot_start_time' => $slot['start'],
                    'slot_end_time' => $slot['end'],
                    'active_slot_key' => $activeSlotKey,
                    'notes' => $validated['notes'] ?: null,
                    'status' => 'requested',
                ]);
            });
        } catch (QueryException) {
            $this->bookingError = 'This time slot was just booked by another patient. Please select another available slot.';
            $this->selectFirstAvailableSlot();
            return;
        }

        if (!$appointment) {
            $this->bookingError = 'The selected time slot is no longer available. Please choose another slot.';
            $this->selectFirstAvailableSlot();
            return;
        }

        if (!empty($this->doctor->email)) {
            try {
                Mail::to($this->doctor->email)->send(new AppointmentRequestedMail($appointment->load('doctor')));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->bookedSummary = $appointment->preferred_date->format('M d, Y') . ' (' . $appointment->preferred_time . ')';
        $this->reset(['patient_name', 'patient_phone', 'patient_email', 'notes']);
        $this->appointmentSubmitted = true;
    }

    public function render()
    {
        $slotData = app(AppointmentSlotService::class)->getSlotsForDate($this->doctor, $this->preferred_date);

        return view('livewire.doctor-profile', compact('slotData'))
            ->title($this->doctor->full_name . ' — HOMEOCARE Pakistan');
    }
}
