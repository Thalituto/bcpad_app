<?php

namespace App\Models;

use App\Observers\UserObserver;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\ValidationException;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token', 'app_authentication_secret', 'app_authentication_recovery_codes'])]
#[ObservedBy([UserObserver::class])]
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, InteractsWithAppAuthentication, InteractsWithAppAuthenticationRecovery, Notifiable;

    public const ROLE_SUPERADMIN = 'superadmin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_MODO = 'modo';

    /**
     * Un seul super administrateur peut exister : il ne peut être ni dupliqué, ni rétrogradé, ni supprimé.
     */
    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->role === self::ROLE_SUPERADMIN) {
                $anotherSuperAdminExists = static::query()
                    ->where('role', self::ROLE_SUPERADMIN)
                    ->when($user->exists, static fn ($query) => $query->whereKeyNot($user->getKey()))
                    ->exists();

                if ($anotherSuperAdminExists) {
                    throw ValidationException::withMessages([
                        'role' => 'Il ne peut y avoir qu’un seul super administrateur.',
                    ]);
                }
            } elseif ($user->exists && $user->getOriginal('role') === self::ROLE_SUPERADMIN) {
                throw ValidationException::withMessages([
                    'role' => 'Le rôle du super administrateur ne peut pas être modifié.',
                ]);
            }
        });

        static::deleting(function (User $user): void {
            $isSuperAdmin = $user->isSuperAdmin()
                || ($user->exists && static::query()->whereKey($user->getKey())->where('role', self::ROLE_SUPERADMIN)->exists());

            if ($isSuperAdmin) {
                throw ValidationException::withMessages([
                    'user' => 'Le super administrateur ne peut pas être supprimé.',
                ]);
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determine whether the user is a super administrator (full access, including users).
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    /**
     * Determine whether the user has administrator privileges (administrator or super administrator).
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN], true);
    }

    /**
     * Determine whether the user is a moderator.
     */
    public function isModerator(): bool
    {
        return $this->role === self::ROLE_MODO;
    }

    /**
     * Libellé lisible du rôle.
     */
    public function roleLabel(): string
    {
        return self::roleOptions()[$this->role] ?? (string) $this->role;
    }

    /**
     * Rôles proposés dans l'administration.
     *
     * @return array<string, string>
     */
    public static function roleOptions(): array
    {
        return [
            self::ROLE_SUPERADMIN => 'Super administrateur',
            self::ROLE_ADMIN => 'Administrateur',
            self::ROLE_MODO => 'Modérateur',
        ];
    }

    /**
     * Autorise l'accès au panneau d'administration Filament.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin'
            && in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN, self::ROLE_MODO], true);
    }
}
