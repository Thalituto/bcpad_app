<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => UserResource::canDelete($this->getRecord())),
        ];
    }

    /**
     * Verrouille les rôles côté serveur : jamais de second super administrateur,
     * et un administrateur ne peut modifier que des modérateurs.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $actor = auth()->user();
        $record = $this->getRecord();

        if ($record->isSuperAdmin()) {
            $data['role'] = User::ROLE_SUPERADMIN;
        } elseif ($actor?->isSuperAdmin()) {
            $data['role'] = in_array($data['role'] ?? null, [User::ROLE_ADMIN, User::ROLE_MODO], true)
                ? $data['role']
                : $record->role;
        } else {
            $data['role'] = User::ROLE_MODO;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
