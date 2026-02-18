<?php

namespace App\Filament\Agent\Resources\AgentProductProfitResource\Pages;

use App\Filament\Agent\Resources\AgentProductProfitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAgentProductProfits extends ListRecords
{
    protected static string $resource = AgentProductProfitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
