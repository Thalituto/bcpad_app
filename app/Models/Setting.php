<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /**
     * Récupère un réglage (mis en cache) avec valeur par défaut.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        try {
            return Cache::rememberForever(
                "settings.{$key}",
                static fn (): ?string => static::query()->where('key', $key)->value('value') ?? $default,
            );
        } catch (Throwable) {
            // Base de données indisponible : on retombe sur la valeur par défaut.
            return $default;
        }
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
     * Informations affichées dans le bloc de contact de la page Contact.
     *
     * @return array{address_title: string, address: string, phone: string, phone_label: string, emails: string, email_label: string}
     */
    public static function contactPageInfo(): array
    {
        return [
            'address_title' => (string) (static::get('contact_address_title') ?: config('bcpad.contact_page.address_title')),
            'address' => (string) (static::get('contact_address') ?: config('bcpad.contact_page.address')),
            'phone' => (string) (static::get('contact_phone') ?: config('bcpad.contact_page.phone')),
            'phone_label' => (string) (static::get('contact_phone_label') ?: config('bcpad.contact_page.phone_label')),
            'emails' => (string) (static::get('contact_emails') ?: config('bcpad.contact_page.emails')),
            'email_label' => (string) (static::get('contact_email_label') ?: config('bcpad.contact_page.email_label')),
        ];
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
