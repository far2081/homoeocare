<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\ClinicBranch;
use App\Models\Doctor;
use Carbon\Carbon;

class AppointmentSlotService
{
    /**
     * Generate all slots and availability metadata for a doctor on a given date (Y-m-d).
     *
     * @return array{
     *     slots: array<int, array{start: string, end: string, label: string, is_booked: bool, is_past: bool, is_available: bool}>,
     *     available: array<int, array{start: string, end: string, label: string, is_booked: bool, is_past: bool, is_available: bool}>,
     *     unavailable_reason: ?string
     * }
     */
    public function getSlotsForDate(Doctor $doctor, string $dateString, ?ClinicBranch $branch = null): array
    {
        $tz = config('app.timezone', 'UTC');
        $now = Carbon::now($tz);

        if ($branch !== null && ($branch->doctor_id !== $doctor->id || !$branch->is_active)) {
            return [
                'slots' => [],
                'available' => [],
                'unavailable_reason' => 'Selected clinic branch is inactive or unavailable.',
            ];
        }

        try {
            $date = Carbon::createFromFormat('Y-m-d', $dateString, $tz)->startOfDay();
        } catch (\Throwable) {
            return [
                'slots' => [],
                'available' => [],
                'unavailable_reason' => 'Invalid date selected.',
            ];
        }

        if ($date->lt($now->copy()->startOfDay())) {
            return [
                'slots' => [],
                'available' => [],
                'unavailable_reason' => 'Past dates cannot be booked.',
            ];
        }

        $unavailability = $doctor->unavailabilities()
            ->whereDate('unavailable_date', $date->toDateString())
            ->first();

        if ($unavailability) {
            return [
                'slots' => [],
                'available' => [],
                'unavailable_reason' => $unavailability->reason ?: 'Doctor is unavailable on this date.',
            ];
        }

        $hasBranchSchedule = $branch !== null && !empty($branch->opening_time) && !empty($branch->closing_time);

        if ($branch !== null && $hasBranchSchedule) {
            $dayName = $date->format('l');
            $workingDays = is_array($branch->working_days) ? $branch->working_days : [];
            if (!empty($workingDays) && !in_array($dayName, $workingDays, true)) {
                return [
                    'slots' => [],
                    'available' => [],
                    'unavailable_reason' => "This branch is closed on {$dayName}s.",
                ];
            }

            if ($branch->opening_time >= $branch->closing_time) {
                return [
                    'slots' => [],
                    'available' => [],
                    'unavailable_reason' => 'Branch consultation hours are not configured.',
                ];
            }

            $slotDuration = max(5, (int) ($branch->slot_duration_minutes ?: 30));
            $branchLimit = $branch->max_daily_appointments !== null ? (int) $branch->max_daily_appointments : null;
            $windows = collect();

            if (!empty($branch->break_start) && !empty($branch->break_end) && $branch->break_start < $branch->break_end) {
                if ($branch->opening_time < $branch->break_start && $branch->break_end < $branch->closing_time) {
                    $windows->push((object) [
                        'start_time' => $branch->opening_time,
                        'end_time' => $branch->break_start,
                        'slot_duration_minutes' => $slotDuration,
                        'break_minutes' => 0,
                        'max_appointments' => $branchLimit,
                    ]);
                    $windows->push((object) [
                        'start_time' => $branch->break_end,
                        'end_time' => $branch->closing_time,
                        'slot_duration_minutes' => $slotDuration,
                        'break_minutes' => 0,
                        'max_appointments' => $branchLimit,
                    ]);
                } else {
                    $windows->push((object) [
                        'start_time' => $branch->opening_time,
                        'end_time' => $branch->closing_time,
                        'slot_duration_minutes' => $slotDuration,
                        'break_minutes' => 0,
                        'max_appointments' => $branchLimit,
                    ]);
                }
            } else {
                $windows->push((object) [
                    'start_time' => $branch->opening_time,
                    'end_time' => $branch->closing_time,
                    'slot_duration_minutes' => $slotDuration,
                    'break_minutes' => 0,
                    'max_appointments' => $branchLimit,
                ]);
            }
        } else {
            $hasAnyConfiguredSchedule = $doctor->availabilities()->exists();

            if ($hasAnyConfiguredSchedule) {
                $windows = $doctor->availabilities()
                    ->where('day_of_week', $date->dayOfWeek)
                    ->where('is_active', true)
                    ->orderBy('start_time')
                    ->get();

                if ($windows->isEmpty()) {
                    return [
                        'slots' => [],
                        'available' => [],
                        'unavailable_reason' => 'No consultation hours configured for this day of the week.',
                    ];
                }
            } else {
                // Backward-compatible default evening window for unconfigured demo profiles
                $windows = collect([(object) [
                    'start_time' => '16:00',
                    'end_time' => '20:00',
                    'slot_duration_minutes' => 30,
                    'break_minutes' => 0,
                    'max_appointments' => null,
                ]]);
            }
        }

        $bookedAppointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('preferred_date', $date->toDateString())
            ->whereIn('status', ['requested', 'confirmed'])
            ->get(['slot_start_time', 'clinic_branch_id']);

        $bookedStarts = $bookedAppointments
            ->pluck('slot_start_time')
            ->filter()
            ->values()
            ->all();

        $dailyLimits = $windows->pluck('max_appointments')->filter(fn ($v) => $v !== null);
        $maxDaily = $dailyLimits->isNotEmpty() ? (int) $dailyLimits->max() : null;
        $relevantCount = $branch !== null
            ? $bookedAppointments->where('clinic_branch_id', $branch->id)->count()
            : $bookedAppointments->count();
        $dailyLimitReached = $maxDaily !== null && $relevantCount >= $maxDaily;

        $slots = [];
        $seenStarts = [];

        foreach ($windows as $window) {
            $cursor = Carbon::createFromFormat('Y-m-d H:i', $date->toDateString() . ' ' . $window->start_time, $tz);
            $windowEnd = Carbon::createFromFormat('Y-m-d H:i', $date->toDateString() . ' ' . $window->end_time, $tz);
            $duration = max(5, (int) $window->slot_duration_minutes);
            $break = max(0, (int) $window->break_minutes);

            while ($cursor->copy()->addMinutes($duration)->lte($windowEnd)) {
                $slotStart = $cursor->format('H:i');
                $slotEndCarbon = $cursor->copy()->addMinutes($duration);
                $slotEnd = $slotEndCarbon->format('H:i');

                if (!isset($seenStarts[$slotStart])) {
                    $seenStarts[$slotStart] = true;
                    $isPast = $cursor->lte($now);
                    $isBooked = in_array($slotStart, $bookedStarts, true);
                    $isAvailable = !$isPast && !$isBooked && !$dailyLimitReached;

                    $slots[] = [
                        'start' => $slotStart,
                        'end' => $slotEnd,
                        'label' => $cursor->format('g:i A') . ' – ' . $slotEndCarbon->format('g:i A'),
                        'is_booked' => $isBooked,
                        'is_past' => $isPast,
                        'is_available' => $isAvailable,
                    ];
                }

                $cursor->addMinutes($duration + $break);
            }
        }

        $available = array_values(array_filter($slots, fn (array $s) => $s['is_available']));

        $reason = null;
        if (empty($available)) {
            $reason = $dailyLimitReached
                ? 'Maximum daily appointments reached for this date.'
                : 'No available time slots remaining for this date.';
        }

        return [
            'slots' => $slots,
            'available' => $available,
            'unavailable_reason' => $reason,
        ];
    }

    /**
     * Find a specific available slot by start time (H:i).
     */
    public function findAvailableSlot(Doctor $doctor, string $dateString, string $slotStart, ?ClinicBranch $branch = null): ?array
    {
        $result = $this->getSlotsForDate($doctor, $dateString, $branch);

        foreach ($result['available'] as $slot) {
            if ($slot['start'] === $slotStart) {
                return $slot;
            }
        }

        return null;
    }
}
