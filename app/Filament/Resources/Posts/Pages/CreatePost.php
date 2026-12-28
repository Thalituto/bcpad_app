<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Posts\PostResource;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    /**
     * L'auteur de l'article est toujours le compte connecté.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }
}
