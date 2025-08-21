<?php

namespace App\Filament\Resources\UsefulLinkResource\Pages;

use App\Filament\Resources\UsefulLinkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUsefulLink extends CreateRecord
{
    protected static string $resource = UsefulLinkResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Useful Link created successfully';
    }

}
