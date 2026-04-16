<?php

namespace App\Filament\Resources\GeneralSettingsResource\Pages;

use App\Filament\Resources\GeneralSettingsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateGeneralSettings extends CreateRecord
{
    protected static string $resource = GeneralSettingsResource::class;

    protected function beforeCreate(): void
    {
        if (static::getResource()::getModel()::exists()) {
            Notification::make()
                ->title('Only one General Settings is allowed')
                ->danger()
                ->send();

            $this->halt();
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}