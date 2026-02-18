<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class OrdersOverTime extends ChartWidget
{
    protected static ?int $sort = 3; // Lower number = appears first
    protected ?string $heading = 'Orders Over Time';

   protected function getData(): array
{
    $orders = \App\Models\Order::select(
            \Illuminate\Support\Facades\DB::raw('DATE(created_at) as date'),
            \Illuminate\Support\Facades\DB::raw('COUNT(*) as count')
        )
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    $labels = $orders->pluck('date')->map(fn($d) => date('d M', strtotime($d)))->toArray();
    $data = $orders->pluck('count')->toArray();

    return [
        'labels' => $labels,
        'datasets' => [
            [
                'label' => 'Orders',
                'data' => $data,
                'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                'borderColor' => 'rgba(59, 130, 246, 1)',
                'fill' => true,
                'tension' => 0.3,
            ],
        ],
    ];
}


    protected function getType(): string
    {
        return 'line';
    }
}
