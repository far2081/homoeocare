<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientComplaint extends Model
{
    public const CATEGORIES = [
        'appointment' => 'Appointment / Scheduling',
        'billing' => 'Billing / Payment Receipt',
        'conduct' => 'Clinic / Staff Conduct',
        'platform' => 'Platform / Technical Issue',
        'other' => 'Other',
    ];

    public const STATUSES = ['open', 'under_review', 'resolved', 'dismissed'];

    protected $fillable = [
        'patient_user_id',
        'doctor_id',
        'appointment_id',
        'category',
        'subject',
        'description',
        'status',
        'admin_response',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_user_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
