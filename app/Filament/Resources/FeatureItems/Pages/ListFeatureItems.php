<?php

namespace App\Filament\Resources\FeatureItems\Pages;

use App\Filament\Resources\FeatureItems\FeatureItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeatureItems extends ListRecords
{
    protected static string $resource = FeatureItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
