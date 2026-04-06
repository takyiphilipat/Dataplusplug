<?php

namespace App\Filament\Resources\Agents\Pages;

use App\Filament\Resources\Agents\AgentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Widgets\AgentOrders;

class ViewAgent extends ViewRecord
{
    protected static string $resource = AgentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
    protected function getFooterWidgets(): array
{
    return [
        AgentOrders::class,
    ];
}

protected function getFooterWidgetsData(): array
{
    return [
        'record' => $this->record,
    ];
}
}
