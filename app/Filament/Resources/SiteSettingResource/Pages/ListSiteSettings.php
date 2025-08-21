<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Resources\Pages\ListRecords;

class ListSiteSettings extends ListRecords
{
    protected static string $resource = SiteSettingResource::class;

    public function mount(): void
    {
        parent::mount();

        $setting = SiteSetting::first();

        if ($setting) {
            // Redirect to edit if the setting exists
            $this->redirect(SiteSettingResource::getUrl('edit', ['record' => $setting]));
        } else {
            // Redirect to create page if no setting exists
            $this->redirect(SiteSettingResource::getUrl('create'));
        }
    }
}
