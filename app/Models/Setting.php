<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use LogsActivity;
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key
     *
     * @param string $key
     * @param mixed $value
     * @return Setting
     */
    public static function setValue(string $key, $value): Setting
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get payment method setting
     *
     * @return string
     */
    public static function getPaymentMethod(): string
    {
        return self::getValue('payment_method', 'payment_gateway');
    }

    /**
     * Get QR code image path
     *
     * @return string|null
     */
    public static function getQrImage(): ?string
    {
        return self::getValue('qr_image');
    }

    public static function allowsAttendanceAwayFromSite(): bool
    {
        return (string) self::getValue('attendance_allow_away_from_site', '0') === '1';
    }

    public static function attendanceGeofenceMeters(): int
    {
        $meters = (int) self::getValue('attendance_geofence_meters', 500);

        return max(50, min(50000, $meters));
    }

    public static function attendancePolicy(): array
    {
        return [
            'allow_away_from_site' => self::allowsAttendanceAwayFromSite(),
            'geofence_meters' => self::attendanceGeofenceMeters(),
        ];
    }
}
