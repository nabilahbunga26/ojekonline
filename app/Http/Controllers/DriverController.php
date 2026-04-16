<?php

namespace App\Http\Controllers;

use App\Models\GeneralSettings;
use Illuminate\Support\Facades\Cache;

class DriverController extends Controller
{
    public function index()
    {
        $seconds = 86400; //24 jam

        $settings = Cache::remember('general_settings', $seconds, function () {
            return GeneralSettings::getSettings();
        });

        return view('pages.driver', compact(
            'settings',
        ));
    }

}