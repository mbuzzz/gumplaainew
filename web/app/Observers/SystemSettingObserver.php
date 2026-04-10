<?php

namespace App\Observers;

use App\Helpers\SchoolHelper;
use App\Models\AuditLog;
use App\Models\SystemSetting;

class SystemSettingObserver
{
    public function updated(SystemSetting $setting): void
    {
        // Flush cache so SchoolHelper picks up fresh values immediately
        SchoolHelper::clearCache();

        AuditLog::record('system_setting', 'SystemSetting', $setting->id, 'updated',
            array_intersect_key($setting->getOriginal(), $setting->getDirty()),
            $setting->getDirty()
        );
    }

    public function created(SystemSetting $setting): void
    {
        SchoolHelper::clearCache();
    }
}
