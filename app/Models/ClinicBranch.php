<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClinicBranch extends Model
{
    public const DAYS = [
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday',
        'Sunday',
    ];

    protected $fillable = [
        'doctor_id',
        'name',
        'address',
        'city',
        'contact_number',
        'email',
        'working_days',
        'opening_time',
        'closing_time',
        'break_start',
        'break_end',
        'slot_duration_minutes',
        'max_daily_appointments',
        'booking_instructions',
        'description',
        'is_active',
    ];

    protected $casts = [
        'working_days' => 'array',
        'slot_duration_minutes' => 'integer',
        'max_daily_appointments' => 'integer',
        'is_active' => 'boolean',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'clinic_branch_id');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(ClinicStaff::class, 'clinic_branch_id');
    }
}
