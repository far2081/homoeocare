<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PlatformSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function defaults(): array
    {
        return [
            'platform_name' => 'HOMEOCARE Pakistan',
            'tagline' => 'Find. Connect. Care.',
            'contact_email' => 'support@homeocare.pk',
            'contact_phone' => '+92 300 0000000',
            'whatsapp_contact' => '923000000000',
            'default_currency' => 'PKR',
            'app_timezone' => config('app.timezone', 'UTC'),
            'cancellation_policy' => 'Appointments can be cancelled prior to the scheduled consultation date.',
            'default_appointment_duration' => '30',
            'doctor_applications_enabled' => '1',
            'patient_registration_enabled' => '1',
            'maintenance_mode' => '0',
            'logo_path' => '',
            'favicon_path' => '',
            'notify_new_doctor_application' => '1',
            'notify_doctor_status' => '1',
            'notify_new_appointment' => '1',
            'notify_appointment_status' => '1',
            'notify_payment_submitted' => '1',
            'notify_payment_status' => '1',
            'notify_subscription_expiry' => '1',
        ];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $defaults = static::defaults();
        $fallback = $default ?? ($defaults[$key] ?? null);

        try {
            if (!Schema::hasTable('platform_settings')) {
                return $fallback;
            }
            $row = static::where('key', $key)->first();
            return $row ? $row->value : $fallback;
        } catch (\Throwable) {
            return $fallback;
        }
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value === null ? '' : (string) $value]
        );
    }

    public static function allSettings(): array
    {
        $defaults = static::defaults();

        try {
            if (!Schema::hasTable('platform_settings')) {
                return $defaults;
            }
            $stored = static::pluck('value', 'key')->all();
            return array_merge($defaults, $stored);
        } catch (\Throwable) {
            return $defaults;
        }
    }

    public static function isEnabled(string $key): bool
    {
        return static::get($key, '1') === '1';
    }
}
