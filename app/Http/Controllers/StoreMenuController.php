<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\MenuSection;
use App\Models\GeneralSettings;
use Illuminate\Support\Facades\Cache;

class StoreMenuController extends Controller
{
    public function index($id)
    {
        $seconds = 86400; //24 jam

        $stores = Store::where('id',$id)->first();

        // Menu Items & Categories - cache 24 jam
        $menuItems = MenuSection::where('store_id', $stores->id)->get(); 

        $dbCategories = MenuSection::where('store_id', $stores->id)->distinct()->pluck('category');
        $categories =  collect(['Semua'])->concat($dbCategories);

        // Settings - cache 24 jam karena jarang berubah
        $settings = Cache::remember('general_settings', $seconds, function () {
            return GeneralSettings::getSettings();
        });
        return view('pages.store_menus', compact(
            'menuItems',
            'categories',
            'settings',
            'stores'
        ));
    }

}