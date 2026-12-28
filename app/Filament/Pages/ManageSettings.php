<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Réglages';

    protected static ?string $title = 'Réglages du site';

    protected static ?string $slug = 'reglages';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $siteInfo = Setting::siteInfo();
        $contactInfo = Setting::contactPageInfo();

        $this->form->fill([
            'contact_email' => Setting::get('contact_email', config('bcpad.contact_email')),
            'phone' => $siteInfo['phone'],
            'header_email' => $siteInfo['email'],
            'opening_hours' => $siteInfo['hours'],
            'contact_address_title' => $contactInfo['address_title'],
            'contact_address' => $contactInfo['address'],
            'contact_phone' => $contactInfo['phone'],
            'contact_phone_label' => $contactInfo['phone_label'],
            'contact_emails' => $contactInfo['emails'],
            'contact_email_label' => $contactInfo['email_label'],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('En-tête du site')
                    ->description('Coordonnées affichées en haut de toutes les pages du site (et dans le pied de page).')
                    ->schema([
                        TextInput::make('phone')
                            ->label('Téléphone')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('header_email')
                            ->label('Adresse e-mail affichée')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('opening_hours')
                            ->label("Horaires d'ouverture")
                            ->required()
                            ->maxLength(255),
                    ])
                    ->footer([
                        Actions::make([
                            Action::make('saveHeader')
                                ->label('Enregistrer l’en-tête')
                                ->icon(Heroicon::OutlinedCheck)
                                ->action('saveHeader'),
                        ]),
                    ]),
                Section::make('Page Contact — informations affichées')
                    ->description('Coordonnées affichées à côté du formulaire sur la page Contact du site.')
                    ->schema([
                        TextInput::make('contact_address_title')
                            ->label('Adresse — titre')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_address')
                            ->label('Adresse — texte')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_phone')
                            ->label('Téléphone')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_phone_label')
                            ->label('Téléphone — libellé')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_emails')
                            ->label('Adresse(s) e-mail affichée(s)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_email_label')
                            ->label('E-mail — libellé')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->footer([
                        Actions::make([
                            Action::make('saveContactInfo')
                                ->label('Enregistrer les informations')
                                ->icon(Heroicon::OutlinedCheck)
                                ->action('saveContactInfo'),
                        ]),
                    ]),
                Section::make('Formulaire de contact')
                    ->description('Adresse à laquelle sont envoyés les messages saisis sur la page Contact du site.')
                    ->schema([
                        TextInput::make('contact_email')
                            ->label('Adresse e-mail destinataire')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->helperText('Par défaut : la valeur de CONTACT_RECIPIENT_EMAIL dans le fichier .env.'),
                    ])
                    ->footer([
                        Actions::make([
                            Action::make('saveContactRecipient')
                                ->label('Enregistrer l’adresse')
                                ->icon(Heroicon::OutlinedCheck)
                                ->action('saveContactRecipient'),
                        ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    EmbeddedSchema::make('form'),
                ])
                    ->id('form'),
            ]);
    }

    /**
     * Enregistre uniquement le bloc « En-tête du site ».
     */
    public function saveHeader(): void
    {
        $state = $this->form->getState();

        Setting::set('phone', $state['phone']);
        Setting::set('header_email', $state['header_email']);
        Setting::set('opening_hours', $state['opening_hours']);

        Notification::make()
            ->title('En-tête du site enregistré')
            ->success()
            ->send();
    }

    /**
     * Enregistre uniquement le bloc « Page Contact — informations affichées ».
     */
    public function saveContactInfo(): void
    {
        $state = $this->form->getState();

        Setting::set('contact_address_title', $state['contact_address_title']);
        Setting::set('contact_address', $state['contact_address']);
        Setting::set('contact_phone', $state['contact_phone']);
        Setting::set('contact_phone_label', $state['contact_phone_label']);
        Setting::set('contact_emails', $state['contact_emails']);
        Setting::set('contact_email_label', $state['contact_email_label']);

        Notification::make()
            ->title('Informations de la page Contact enregistrées')
            ->success()
            ->send();
    }

    /**
     * Enregistre uniquement le bloc « Formulaire de contact » (adresse destinataire).
     */
    public function saveContactRecipient(): void
    {
        $state = $this->form->getState();

        Setting::set('contact_email', $state['contact_email']);

        Notification::make()
            ->title('Adresse destinataire enregistrée')
            ->success()
            ->send();
    }
}
