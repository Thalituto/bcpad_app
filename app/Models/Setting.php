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
}
