<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalStore extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'city',
        'address',
        'phone',
        'timings',
        'brands_available',
        'home_delivery',
        'is_demo',
    ];

    protected $casts = [
        'home_delivery' => 'boolean',
        'is_demo' => 'boolean',
    ];

    public function getBrandsListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->brands_available ?? ''))));
    }
}
