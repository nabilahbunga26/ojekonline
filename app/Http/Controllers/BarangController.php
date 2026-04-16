<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\MenuSection;
use App\Models\GeneralSettings;
use Illuminate\Support\Facades\Cache;

class BarangController extends Controller
{
    public function index()
    {
        $seconds = 86400; //24 jam

        $stores = Store::all();

      


        // Menu Items & Categories - cache 24 jam
        $menuItems = MenuSection::all(); 

        // Settings - cache 24 jam karena jarang berubah
        $settings = Cache::remember('general_settings', $seconds, function () {
            return GeneralSettings::getSettings();
        });

        return view('pages.barang', compact(
            'settings',
            'menuItems',
            'stores'
        ));
    }
}
