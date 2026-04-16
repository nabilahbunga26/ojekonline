<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;

class WebsitePreview extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $title = 'Website Preview';
    protected static string $view = 'filament.pages.website-preview';

    public function getMaxContentWidth(): MaxWidth
{
    return MaxWidth::Full;
}
}
