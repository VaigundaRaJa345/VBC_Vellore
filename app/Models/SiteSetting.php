<?php

namespace App\Models;

use App\Services\CampusContext;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['campus_id', 'key', 'value'];

    public static function getValue(string $key, ?string $default = null, ?int $campusId = null): ?string
    {
        try {
            $campusId = $campusId ?? CampusContext::currentId();
            $setting = static::where('campus_id', $campusId)->where('key', $key)->first();

            return $setting ? $setting->value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value, ?int $campusId = null): void
    {
        $campusId = $campusId ?? CampusContext::currentId();
        static::updateOrCreate(['campus_id' => $campusId, 'key' => $key], ['value' => $value]);
    }
}
