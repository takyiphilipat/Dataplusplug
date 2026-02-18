<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    // Widget takes full width


    // 4 columns layout (2x2 grid)

    protected function getColumns(): int
    {
        return 2; // 2-column grid
    }

    protected function getStats(): array
    {
        return [
            // Card 1: Products
            Stat::make('Total Packages', Product::count())
                ->description('Packages in inventory')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success')
                ->chart([7, 3, 10, 5, 15, 4, 17]),

            // Card 2: Categories
            Stat::make('Total Networks', Category::count())
                ->description('Package Networks')
                ->descriptionIcon('heroicon-m-tag')
                ->color('primary'),

            // Card 3: Users
            Stat::make('Total Users', User::count())
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning'),

            // Card 4: Orders
            Stat::make('Total Orders', Order::count())
                ->description('All orders')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),
        ];
    }
}
