<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSiteSetting extends CreateRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected function afterCreate(): void
    {
        // Redirect to the edit page after creation to maintain singleton behavior
        $this->redirect(SiteSettingResource::getUrl('edit', ['record' => $this->record]));
    }
}