<?php

namespace App\Filament\Resources\Videos\Pages;

use App\Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Videos\VideoResource;

class CreateVideo extends CreateRecord
{
    protected static string $resource = VideoResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
