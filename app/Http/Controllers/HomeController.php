<?php

namespace App\Http\Controllers;

use App\Models\GeneralSettings;
use App\Models\MenuSection;
use App\Models\Store;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $seconds = 86400; //24 jam

        $stores = Store::inRandomOrder()->limit(3)->get();


        // Menu Items & Categories - cache 24 jam
        $menuItems = MenuSection::all(); 

        // Settings - cache 24 jam karena jarang berubah
        $settings = Cache::remember('general_settings', $seconds, function () {
            return GeneralSettings::getSettings();
        });

        return view('pages.home', compact(
            'settings',
            'menuItems',
            'stores'
        ));
    }

}