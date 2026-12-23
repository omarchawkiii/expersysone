<?php

namespace App\Filament\Resources\Users;

use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $modelLabel = 'administrateur';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        // Your own password is changed from the profile page, which keeps you signed in.
        $isSelf = fn (?User $record): bool => $record?->is(auth()->user()) ?? false;

        return $schema->columns(1)->components([
            TextInput::make('name')->label('Nom')->required()->maxLength(120),
            TextInput::make('email')->label('E-mail')->email()->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('password')->label('Mot de passe')
                ->password()->revealable()->autocomplete('new-password')
                ->rule(Password::min(8))
                ->same('password_confirmation')
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->helperText(fn (string $operation): string => $operation === 'create' ? '8 caractères minimum.' : 'Laissez vide pour conserver le mot de passe actuel.')
                ->hidden($isSelf),
            TextInput::make('password_confirmation')->label('Confirmer le mot de passe')
                ->password()->revealable()->autocomplete('new-password')
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(false)
                ->hidden($isSelf),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable()
                    ->description(fn (User $record): ?string => $record->is(auth()->user()) ? 'Vous' : null),
                TextColumn::make('email')->label('E-mail')->searchable(),
                TextColumn::make('created_at')->label('Ajouté le')->date('d/m/Y'),
            ])
            ->recordActions([
                EditAction::make(),
                // Nobody can delete their own account, so at least one admin always remains.
                DeleteAction::make()->hidden(fn (User $record): bool => $record->is(auth()->user())),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageUsers::route('/')];
    }
}
