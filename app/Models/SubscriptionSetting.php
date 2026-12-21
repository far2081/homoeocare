<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getGatedFeatures(): array
    {
        $row = static::where('key', 'gated_features')->first();
        if (!$row || !$row->value) {
            return [];
        }

        $decoded = json_decode($row->value, true);
        return is_array($decoded) ? $decoded : [];
    }

    public static function setGatedFeatures(array $features): void
    {
        static::updateOrCreate(
            ['key' => 'gated_features'],
            ['value' => json_encode(array_values(array_unique($features)))]
        );
    }
}
