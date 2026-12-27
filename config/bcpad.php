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

];
