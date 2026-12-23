<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Support\Blocks;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $modelLabel = 'page';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Réglages de la page')->columns(2)->collapsible()->schema([
                TextInput::make('title')->label('Titre')->required()->maxLength(120),
                TextInput::make('slug')->label('Adresse (URL)')
                    ->required()->alphaDash()->unique(ignoreRecord: true)
                    ->notIn(['admin', 'help-center', 'contact', 'up'])
                    ->disabled(fn (?Page $record): bool => $record?->slug === 'home'),
                Select::make('accent')->label('Couleur')->options(Blocks::ACCENTS)->default('blue')->required(),
                Toggle::make('is_published')->label('Publiée')->default(true)->inline(false),
                TextInput::make('seo_title')->label('Titre pour Google')->maxLength(70)
                    ->helperText('Laisser vide pour utiliser le titre de la page. 50 à 60 caractères conseillés.')->columnSpanFull(),
                Textarea::make('meta_description')->label('Description pour Google')->rows(2)->maxLength(300)->helperText('120 à 155 caractères conseillés.')->columnSpanFull(),
            ]),
            Builder::make('blocks')->label('Contenu de la page')
                ->blocks(Blocks::all())
                ->collapsible()->collapsed()->cloneable()->reorderableWithButtons()
                ->blockNumbers(false)
                ->addActionLabel('Ajouter un bloc'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable(),
                TextColumn::make('slug')->label('URL')->formatStateUsing(fn (string $state): string => $state === 'home' ? '/' : '/'.$state),
                IconColumn::make('is_published')->label('Publiée')->boolean(),
                TextColumn::make('updated_at')->label('Modifiée')->since(),
            ])
            ->recordActions([
                Action::make('view')->label('Voir')->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Page $record): string => url($record->slug === 'home' ? '/' : $record->slug), shouldOpenInNewTab: true),
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
