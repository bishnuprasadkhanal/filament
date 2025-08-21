<?php

namespace App\Filament\Resources\AboutCompanyResource\Pages;

use App\Filament\Resources\AboutCompanyResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAboutCompany extends CreateRecord
{
    protected static string $resource = AboutCompanyResource::class;

    protected function afterCreate(): void
    {
        // Redirect to the edit page after creation to maintain singleton behavior
        $this->redirect(AboutCompanyResource::getUrl('edit', ['record' => $this->record]));
    }
}
