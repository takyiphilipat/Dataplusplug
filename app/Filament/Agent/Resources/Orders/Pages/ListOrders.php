<?php

namespace App\Filament\Agent\Resources\Orders\Pages;

use App\Filament\Agent\Resources\Orders\OrderResource;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Agents can't create orders
        ];
    }
}
