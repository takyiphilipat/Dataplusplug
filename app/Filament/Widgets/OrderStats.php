<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStats extends StatsOverviewWidget
{
    protected function getColumns(): int
    {
        return 2; // 2-column grid
    }

    protected function getStats(): array
    {
        $totalOrders = Order::count();
        $successfulOrders = Order::where('payment_status', 'success')->count();
        $revenue = Order::where('payment_status', 'success')->sum('price');

        return [
            Stat::make('Total Orders', $totalOrders)
                ->icon('heroicon-o-shopping-bag')
                ->color('primary')
                ->description('All orders placed')
                ->columnSpan(1), // ✅ first column

            Stat::make('Successful Orders', $successfulOrders)
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->description('Completed payments')
                ->columnSpan(1), // ✅ second column

            Stat::make('Revenue', number_format($revenue, 2))
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->description('Total revenue from successful orders')
                ->columnSpan('full')
                ->chart([7, 3, 10, 5, 15, 4, 17]), // ✅ spans full width
        ];
    }
}