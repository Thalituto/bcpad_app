<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Formulaire de contact
    |--------------------------------------------------------------------------
    |
    | Adresse e-mail qui reçoit les messages envoyés depuis le formulaire de
    | contact. Elle peut être surchargée depuis le backoffice (Réglages).
    |
    */

    'contact_email' => env('CONTACT_RECIPIENT_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Année de création (sert au calcul des années d'expérience)
    |--------------------------------------------------------------------------
    */

    'founded_year' => 1992,

    /*
    |--------------------------------------------------------------------------
    | Coordonnées affichées dans l'en-tête et le pied de page
    |--------------------------------------------------------------------------
    |
    | Valeurs par défaut, surchargeables depuis le backoffice (Réglages).
    |
    */

    'site' => [
        'phone' => env('SITE_PHONE', '+243 81 51 26 433'),
        'email' => env('SITE_EMAIL', 'bcpad_cec@yahoo.fr'),
        'opening_hours' => env('SITE_OPENING_HOURS', 'Lundi - Vendredi: 8:00 - 16:00 / fermer le week-end'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Bloc d'informations de la page Contact
    |--------------------------------------------------------------------------
    |
    | Valeurs par défaut, surchargeables depuis le backoffice (Réglages).
    |
    */

    'contact_page' => [
        'address_title' => env('CONTACT_ADDRESS_TITLE', 'REPUBLIQUE DEMOCRATIQUE DU CONGO .'),
        'address' => env('CONTACT_ADDRESS', 'Cité de Kimpese, Territoire de Songololo, Kongo Central'),
        'phone' => env('CONTACT_PAGE_PHONE', '(+243) 81 51 26 433 : 097419124'),
        'phone_label' => env('CONTACT_PAGE_PHONE_LABEL', 'contact'),
        'emails' => env('CONTACT_PAGE_EMAILS', 'bcpad_cec@yahoo.fr/ tutomah@yahoo.fr'),
        'email_label' => env('CONTACT_PAGE_EMAIL_LABEL', 'Envoyez nous un message'),
    ],

];
