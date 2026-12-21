<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = [
        'doctor_id',
        'clinic_branch_id',
        'user_id',
        'patient_name',
        'patient_phone',
        'patient_email',
        'preferred_date',
        'preferred_time',
        'slot_start_time',
        'slot_end_time',
        'active_slot_key',
        'notes',
        'status',
        'checked_in_at',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'checked_in_at' => 'datetime',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(ClinicBranch::class, 'clinic_branch_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(DoctorReview::class);
    }
}
