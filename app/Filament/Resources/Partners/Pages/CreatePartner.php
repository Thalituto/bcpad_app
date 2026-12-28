<?php

namespace App\Filament\Resources\Partners\Pages;

use App\Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Partners\PartnerResource;

class CreatePartner extends CreateRecord
{
    protected static string $resource = PartnerResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
