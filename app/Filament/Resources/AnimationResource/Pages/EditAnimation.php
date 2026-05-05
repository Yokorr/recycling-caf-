<?php

namespace App\Filament\Resources\AnimationResource\Pages;

use App\Filament\Resources\AnimationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAnimation extends EditRecord
{
    protected static string $resource = AnimationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
