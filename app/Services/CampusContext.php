<?php

namespace App\Services;

use App\Models\Campus;

class CampusContext
{
    protected static ?Campus $current = null;

    public static function set(?Campus $campus): void
    {
        static::$current = $campus;
    }

    public static function current(): ?Campus
    {
        if (static::$current !== null) {
            return static::$current;
        }

        try {
            return static::$current = Campus::where('slug', 'vellore')->first() ?? Campus::first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function currentId(): ?int
    {
        return static::current()?->id;
    }

    public static function clear(): void
    {
        static::$current = null;
    }
}
