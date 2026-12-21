<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    protected $fillable = [
        'doctor_id',
        'patient_user_id',
        'appointment_id',
        'follow_up_appointment_id',
        'patient_name',
        'patient_phone',
        'consultation_date',
        'presenting_complaints',
        'case_history',
        'observations',
        'assessment',
        'consultation_notes',
        'follow_up_date',
        'follow_up_instructions',
        'is_shared_with_patient',
        'status',
    ];

    protected $casts = [
        'consultation_date' => 'date',
        'follow_up_date' => 'date',
        'is_shared_with_patient' => 'boolean',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_user_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function followUpAppointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'follow_up_appointment_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }
}
