<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Category;

class ProductsChart extends ChartWidget
{
    protected static ?int $sort = 2; // Lower number = appears first

    protected ?string $heading = 'Packages per Network';
    protected ?string $pollingInterval = '10s';

    protected function getData(): array
    {
        $categories = Category::withCount('products')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Packages per Network',
                    'data' => $categories->pluck('products_count'),
                    'backgroundColor' => [
                        'rgb(255, 205, 86)',
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(75, 192, 192)',
                        'rgb(153, 102, 255)',
                    ],
                ],
            ],
            'labels' => $categories->pluck('name'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
