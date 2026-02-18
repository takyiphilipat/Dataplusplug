<?php

namespace App\Filament\Agent\Resources\AgentProductProfitResource\Pages;

use App\Filament\Agent\Resources\AgentProductProfitResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAgentProductProfit extends EditRecord
{
    protected static string $resource = AgentProductProfitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
