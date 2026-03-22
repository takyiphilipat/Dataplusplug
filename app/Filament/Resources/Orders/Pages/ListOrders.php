<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\NagonuService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function mount(): void
    {
        parent::mount(); // ← important — don't skip this

        // Auto sync all processing orders with Nagonu on page load
        Order::where('delivery_status', 'processing')
            ->whereNotNull('nagonu_reference_id')
            ->each(function ($order) {
                app(NagonuService::class)->syncOrderStatus($order);
            });
    }
}
