<?php

namespace App\Filament\Resources\AboutCompanyResource\Pages;

use App\Filament\Resources\AboutCompanyResource;
use App\Models\AboutCompany;
use Filament\Resources\Pages\ListRecords;

class ListAboutCompanies extends ListRecords
{
    protected static string $resource = AboutCompanyResource::class;

    public function mount(): void
    {
        parent::mount();

        $aboutCompany = AboutCompany::first();

        if ($aboutCompany) {
            // Redirect to edit if the setting exists
            $this->redirect(AboutCompanyResource::getUrl('edit', ['record' => $aboutCompany]));
        } else {
            // Redirect to create page if no setting exists
            $this->redirect(AboutCompanyResource::getUrl('create'));
        }
    }
}
