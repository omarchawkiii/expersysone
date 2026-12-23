<?php

namespace App\Filament\Support;

use App\Support\Icons;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;

class Blocks
{
    public const ACCENTS = [
        'blue' => 'Bleu',
        'amber' => 'Ambre',
        'cyan' => 'Cyan',
        'violet' => 'Violet',
        'green' => 'Vert',
    ];

    public static function media(string $name = 'media', string $label = 'Image ou vidéo'): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->disk('public')
            ->directory('media')
            ->visibility('public')
            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/gif', 'video/mp4', 'video/webm'])
            ->maxSize(20480)
            ->openable();
    }

    /**
     * @return array<Block>
     */
    public static function all(): array
    {
        return [
            self::block('hero', 'Bannière principale', [
                self::eyebrow(),
                self::title(),
                Textarea::make('text')->label('Texte')->rows(5),
                self::media(),
                Grid::make(2)->schema([
                    TextInput::make('primary_label')->label('Bouton principal'),
                    TextInput::make('primary_url')->label('Lien'),
                    TextInput::make('secondary_label')->label('Bouton secondaire'),
                    TextInput::make('secondary_url')->label('Lien'),
                ]),
            ]),
            self::block('cards', 'Grille de cartes', [
                self::eyebrow(),
                self::title(required: false),
                Textarea::make('intro')->label('Introduction')->rows(2),
                Grid::make(2)->schema([
                    Select::make('columns')->label('Colonnes')->options(['2' => '2', '3' => '3', '4' => '4'])->default('3')->required(),
                    TextInput::make('anchor')->label('Ancre (optionnel)')->alphaDash(),
                ]),
                self::repeater('items', 'Cartes', [
                    Grid::make(2)->schema([
                        TextInput::make('title')->label('Titre')->required(),
                        Select::make('icon')->label('Icône')->options(Icons::options())->searchable()->default('layers')->required(),
                    ]),
                    Textarea::make('text')->label('Texte')->rows(3),
                    TextInput::make('url')->label('Lien (optionnel)'),
                ], 'title'),
            ]),
            self::block('media_text', 'Image + texte', [
                self::title(),
                Textarea::make('text')->label('Texte')->rows(4),
                self::media(),
                Toggle::make('reverse')->label('Image à droite'),
                self::repeater('items', 'Liste à puces', [TextInput::make('text')->label('Texte')->required()], 'text'),
                Grid::make(2)->schema([
                    TextInput::make('button_label')->label('Bouton'),
                    TextInput::make('button_url')->label('Lien'),
                ]),
            ]),
            self::block('showcase', 'Vitrine des produits', [
                self::title(),
                self::repeater('products', 'Produits', [
                    Grid::make(3)->schema([
                        TextInput::make('name')->label('Nom')->required(),
                        self::accent(),
                        TextInput::make('url')->label('Lien'),
                    ]),
                    Textarea::make('text')->label('Texte')->rows(3),
                    self::repeater('slides', 'Captures d’écran', [
                        TextInput::make('label')->label('Légende')->required(),
                        self::media()->required(),
                    ], 'label'),
                ], 'name'),
            ]),
            self::block('stat', 'Chiffre clé', [
                self::eyebrow(),
                self::title(),
                Grid::make(2)->schema([
                    TextInput::make('value')->label('Valeur')->numeric()->required(),
                    TextInput::make('suffix')->label('Unité')->default('%'),
                ]),
                Textarea::make('highlight')->label('Phrase mise en avant')->rows(2),
                Textarea::make('text')->label('Texte')->rows(5),
            ]),
            self::block('pricing', 'Tarifs', [
                self::eyebrow(),
                self::title(),
                Textarea::make('intro')->label('Introduction')->rows(2),
                self::repeater('plans', 'Offres', [
                    Grid::make(2)->schema([TextInput::make('name')->label('Nom')->required(), self::accent()]),
                    Textarea::make('description')->label('Description')->rows(2),
                    self::repeater('features', 'Inclus', [TextInput::make('text')->label('Fonctionnalité')->required()], 'text'),
                    TextInput::make('highlights')->label('Atouts (séparés par |)'),
                    Grid::make(2)->schema([
                        TextInput::make('button_label')->label('Bouton'),
                        TextInput::make('button_url')->label('Lien'),
                    ]),
                ], 'name'),
            ]),
            self::block('logos', 'Logos partenaires', [
                TextInput::make('title')->label('Titre'),
                self::repeater('logos', 'Logos', [
                    TextInput::make('name')->label('Nom')->required(),
                    self::media('image', 'Logo')->required(),
                ], 'name'),
            ]),
            self::block('cta', 'Appel à l’action', [
                self::title(),
                Textarea::make('text')->label('Texte')->rows(2),
                Grid::make(2)->schema([
                    TextInput::make('button_label')->label('Bouton'),
                    TextInput::make('button_url')->label('Lien'),
                ]),
            ]),
            self::block('contact', 'Contact (formulaire)', [
                self::eyebrow(),
                self::title(),
                Toggle::make('show_map')->label('Afficher la carte'),
            ]),
        ];
    }

    private static function block(string $name, string $label, array $schema): Block
    {
        return Block::make($name)
            ->label(fn (?array $state): string => filled($state['title'] ?? null)
                ? $label.' — '.str_replace('*', '', $state['title'])
                : $label)
            ->schema($schema);
    }

    private static function eyebrow(): TextInput
    {
        return TextInput::make('eyebrow')->label('Sur-titre');
    }

    private static function title(bool $required = true): TextInput
    {
        return TextInput::make('title')->label('Titre')->required($required)
            ->helperText('Entourez des mots avec *des étoiles* pour les mettre en couleur.');
    }

    private static function accent(): Select
    {
        return Select::make('accent')->label('Couleur')->options(self::ACCENTS)->default('blue')->required();
    }

    private static function repeater(string $name, string $label, array $schema, string $titleKey): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->schema($schema)
            ->itemLabel(fn (array $state): ?string => $state[$titleKey] ?? null)
            ->collapsible()
            ->collapsed()
            ->reorderableWithButtons()
            ->defaultItems(0);
    }
}
