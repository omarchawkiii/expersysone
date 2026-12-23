<?php

namespace App\Filament\Resources\ContactMessages;

use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $modelLabel = 'message';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        return (string) (ContactMessage::query()->whereNull('read_at')->count() ?: '') ?: null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('name')->label('Nom'),
            TextEntry::make('email')->label('E-mail')->copyable(),
            TextEntry::make('phone')->label('Téléphone')->placeholder('—'),
            TextEntry::make('type')->label('Demande'),
            TextEntry::make('sent_to')->label('E-mail envoyé à')->placeholder('Non envoyé'),
            TextEntry::make('sent_at')->label('Envoyé le')->dateTime('d/m/Y H:i')->placeholder('—'),
            TextEntry::make('message')->label('Message')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')->label('Lu')->boolean()->getStateUsing(fn (ContactMessage $record): bool => $record->read_at !== null),
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable(),
                TextColumn::make('type')->label('Demande')->badge(),
                TextColumn::make('sent_to')->label('Envoyé à')->placeholder('Non envoyé'),
                TextColumn::make('created_at')->label('Reçu')->since(),
            ])
            ->filters([SelectFilter::make('type')->label('Demande')->options(array_combine(ContactMessage::TYPES, ContactMessage::TYPES))])
            ->recordActions([
                ViewAction::make()->mountUsing(fn (ContactMessage $record) => $record->read_at ?? $record->update(['read_at' => now()])),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListContactMessages::route('/')];
    }
}
