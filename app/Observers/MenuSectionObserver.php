<?php

namespace App\Observers;

use App\Models\MenuSection;
use Illuminate\Support\Facades\Cache;

class MenuSectionObserver
{
    public function created(MenuSection $menuSection): void
    {
        $this->clearMenuCache();
    }

    public function updated(MenuSection $menuSection): void
    {
        $this->clearMenuCache();
    }

    public function deleted(MenuSection $menuSection): void
    {
        $this->clearMenuCache();
    }

    private function clearMenuCache(): void
    {
        Cache::forget('menu_items');
        Cache::forget('menu_categories');
    }
}