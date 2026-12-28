<?php

namespace App\Filament\Resources\Slides\Pages;

use App\Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Slides\SlideResource;

class CreateSlide extends CreateRecord
{
    protected static string $resource = SlideResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
