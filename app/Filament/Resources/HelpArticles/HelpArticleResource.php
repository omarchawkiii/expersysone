<?php

namespace App\Filament\Resources\HelpArticles;

use App\Models\HelpArticle;
use App\Support\Icons;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class HelpArticleResource extends Resource
{
    protected static ?string $model = HelpArticle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLifebuoy;

    protected static ?string $modelLabel = 'article d’aide';

    protected static ?string $pluralModelLabel = 'articles d’aide';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Titre')->required(),
            TextInput::make('slug')->label('Adresse (URL)')->required()->alphaDash()->unique(ignoreRecord: true),
            TextInput::make('summary')->label('Résumé')->maxLength(255)->columnSpanFull(),
            Select::make('icon')->label('Icône')->options(Icons::options())->searchable()->default('book')->required(),
            TextInput::make('sort')->label('Ordre')->numeric()->default(0)->required(),
            Toggle::make('is_published')->label('Publié')->default(true),
            RichEditor::make('body')->label('Contenu')
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsDirectory('media')
                ->fileAttachmentsVisibility('public')
                ->toolbarButtons([
                    ['bold', 'italic', 'link', 'code'],
                    ['h2', 'h3'],
                    ['bulletList', 'orderedList'],
                    ['table', 'attachFiles'],
                    ['undo', 'redo'],
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable(),
                TextColumn::make('summary')->label('Résumé')->limit(60),
                ToggleColumn::make('is_published')->label('Publié'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHelpArticles::route('/'),
            'create' => Pages\CreateHelpArticle::route('/create'),
            'edit' => Pages\EditHelpArticle::route('/{record}/edit'),
        ];
    }
}
