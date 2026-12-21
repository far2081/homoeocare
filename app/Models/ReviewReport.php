<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewReport extends Model
{
    protected $fillable = [
        'doctor_review_id',
        'user_id',
        'reason',
        'status',
    ];

    public function review(): BelongsTo
    {
        return $this->belongsTo(DoctorReview::class, 'doctor_review_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
