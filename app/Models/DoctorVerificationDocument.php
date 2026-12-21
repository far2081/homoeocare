<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorVerificationDocument extends Model
{
    protected $fillable = [
        'doctor_id',
        'document_type',
        'stored_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->document_type) {
            'nch_certificate' => 'NCH Registration Certificate',
            'qualification_certificate' => 'Qualification Certificate',
            'supporting_document' => 'Supporting Document',
            default => 'Verification Document',
        };
    }
}
