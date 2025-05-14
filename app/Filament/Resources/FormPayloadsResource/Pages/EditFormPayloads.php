<?php

namespace App\Filament\Resources\FormPayloadsResource\Pages;

use App\Filament\Resources\FormPayloadsResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFormPayloads extends EditRecord
{
    protected static string $resource = FormPayloadsResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
