<?php

namespace App\Filament\Resources\FeatureItems\Pages;

use App\Filament\Resources\FeatureItems\FeatureItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFeatureItem extends EditRecord
{
    protected static string $resource = FeatureItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
