<?php

namespace App\Helpers;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;

class SchoolHelper
{
    const CACHE_TTL = 3600; // 1 hour

    /**
     * Get the current school type from system settings (cached).
     */
    public static function getSchoolType(): string
    {
        return Cache::remember('system.school_type', self::CACHE_TTL, function () {
            return SystemSetting::where('key', 'school_type')->value('value') ?? 'smp';
        });
    }

    /**
     * Check if the school type is SMK (has departments/jurusan).
     */
    public static function isSmk(): bool
    {
        return static::getSchoolType() === 'smk';
    }

    /**
     * Check if departments should be shown.
     */
    public static function hasDepartments(): bool
    {
        return static::isSmk();
    }

    /**
     * Flush school-related cache (call when settings are updated).
     */
    public static function clearCache(): void
    {
        Cache::forget('system.school_type');
    }
}

