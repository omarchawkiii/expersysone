<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('Voir sur le site')->color('gray')
                ->url(fn (): string => url($this->record->slug === 'home' ? '/' : $this->record->slug), shouldOpenInNewTab: true),
            DeleteAction::make()->hidden(fn (): bool => $this->record->slug === 'home'),
        ];
    }
}
