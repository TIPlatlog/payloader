<?php

namespace App\Filament\Resources\TermoResource\Pages;

use App\Filament\Resources\TermoResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTermo extends EditRecord
{
    protected static string $resource = TermoResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
