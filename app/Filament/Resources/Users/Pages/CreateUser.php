<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Users\UserResource;
use App\Mail\NewUserCredentials;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    private ?string $generatedPassword = null;

    /**
     * Génère un mot de passe sécurisé pour le nouveau compte.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->generatedPassword = Str::password(14);
        $data['password'] = $this->generatedPassword;

        // Jamais de nouveau super administrateur ; un administrateur ne crée que des modérateurs.
        $data['role'] = auth()->user()?->isSuperAdmin() && ($data['role'] ?? null) === User::ROLE_ADMIN
            ? User::ROLE_ADMIN
            : User::ROLE_MODO;

        return $data;
    }

    /**
     * Envoie ses identifiants au nouvel utilisateur par e-mail.
     */
    protected function afterCreate(): void
    {
        $user = $this->getRecord();

        try {
            Mail::to($user->email)->send(new NewUserCredentials($user, (string) $this->generatedPassword));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Affiche le mot de passe une seule fois, juste après la création.
     */
    protected function getCreatedNotification(): ?Notification
    {
        $user = $this->getRecord();

        return Notification::make()
            ->success()
            ->title('Compte créé')
            ->body("Mot de passe généré pour {$user->email} : {$this->generatedPassword}\nCe mot de passe ne sera plus affiché. Il a été envoyé par e-mail à l’utilisateur.")
            ->persistent();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
