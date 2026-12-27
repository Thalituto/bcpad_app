<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /**
     * Récupère un réglage (mis en cache) avec valeur par défaut.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        return Cache::rememberForever(
            "settings.{$key}",
            static fn (): ?string => static::query()->where('key', $key)->value('value') ?? $default,
        );
    }

    /**
     * Enregistre un réglage et invalide le cache.
     */
    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("settings.{$key}");
    }

    /**
     * Adresse e-mail qui reçoit les messages du formulaire de contact.
     */
    public static function contactEmail(): ?string
    {
        return static::get('contact_email') ?: config('bcpad.contact_email');
    }

    /**
     * Coordonnées affichées dans l'en-tête et le pied de page du site.
     *
     * @return array{phone: string, email: string, hours: string}
     */
    public static function siteInfo(): array
    {
        return [
            'phone' => (string) (static::get('phone') ?: config('bcpad.site.phone')),
            'email' => (string) (static::get('header_email') ?: config('bcpad.site.email')),
            'hours' => (string) (static::get('opening_hours') ?: config('bcpad.site.opening_hours')),
        ];
    }
}
