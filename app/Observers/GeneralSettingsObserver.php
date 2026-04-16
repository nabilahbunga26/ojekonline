<?php

namespace App\Observers;

use App\Models\GeneralSettings;
use Illuminate\Support\Facades\Cache;

class GeneralSettingsObserver
{
    public function updated(GeneralSettings $settings): void
    {
        Cache::forget('general_settings');
    }
}