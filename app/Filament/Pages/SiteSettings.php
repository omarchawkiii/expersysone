<?php

namespace App\Filament\Pages;

use App\Filament\Support\Blocks;
use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Coordonnées & pied de page';

    protected static ?string $title = 'Coordonnées & pied de page';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.pages.site-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::query()->pluck('value', 'key')->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Identité')->schema([
                Blocks::media('logo', 'Logo'),
                TextInput::make('tagline')->label('Slogan'),
                Textarea::make('about')->label('Présentation (pied de page)')->rows(4),
            ]),
            Section::make('Destinataires du formulaire de contact')
                ->description('Chaque demande est envoyée à l’adresse correspondant à son type.')
                ->columns(3)->schema([
                    TextInput::make('mail_sales')->label('Sales Inquiry')->email()->required(),
                    TextInput::make('mail_support')->label('Support Inquiry')->email()->required(),
                    TextInput::make('mail_others')->label('Others')->email()->required(),
                ]),
            Section::make('Contact')->columns(2)->schema([
                TextInput::make('email')->label('E-mail')->email()->required(),
                TextInput::make('phone')->label('Téléphone'),
                Textarea::make('address')->label('Adresse')->rows(2)->columnSpanFull(),
                TextInput::make('hours_week')->label('Horaires en semaine'),
                TextInput::make('hours_weekend')->label('Horaires du week-end'),
                TextInput::make('map_url')->label('Lien d’intégration Google Maps')->url()->startsWith('https://www.google.com/maps')->columnSpanFull(),
            ]),
        ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Notification::make()->success()->title('Enregistré')->send();
    }
}
