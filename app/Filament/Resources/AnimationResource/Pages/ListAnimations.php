<?php

namespace App\Filament\Resources\AnimationResource\Pages;

use App\Filament\Resources\AnimationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAnimations extends ListRecords
{
    protected static string $resource = AnimationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
