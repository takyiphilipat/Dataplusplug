<?php

namespace App\Filament\Agent\Resources\Orders\Pages;

use App\Filament\Agent\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Resources\Pages\ListRecords;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\ChartWidget;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            OrderStatsWidget::class,
            OrderChartWidget::class,
        ];
    }
}

// ── Stats Widget ──────────────────────────────────────────────
class OrderStatsWidget extends BaseWidget
{
    protected ?string $heading = null;
    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $agent = auth()->user()->agent;

        $todayCount = Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->whereDate('created_at', today())
            ->count();

        $weekCount = Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $totalCount = Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->count();

        $todayProfit = (float) Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->whereDate('created_at', today())
            ->sum('agent_profit');

        $totalProfit = (float) Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->sum('agent_profit');

        $last7 = collect(range(6, 0))->map(fn($d) =>
            Order::where('agent_id', $agent->id)
                ->where('payment_status', 'success')
                ->whereDate('created_at', now()->subDays($d))
                ->count()
        )->toArray();

        return [
            Stat::make("Today's Orders", $todayCount)
                ->description('GHS ' . number_format($todayProfit, 2) . ' profit today')
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->chart($last7)
                ->color('success'),

            Stat::make("This Week", $weekCount)
                ->description('Orders this week')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->chart($last7)
                ->color('info'),

            Stat::make("Total Orders", $totalCount)
                ->description('GHS ' . number_format($totalProfit, 2) . ' total profit')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->chart($last7)
                ->color('primary'),
        ];
    }
}

// ── Chart Widget ──────────────────────────────────────────────
class OrderChartWidget extends ChartWidget
{
    protected ?string $heading = 'Orders Per Day (Last 14 Days)';
    protected ?string $maxHeight = '200px';
    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $agent = auth()->user()->agent;

        $labels = [];
        $data   = [];

        foreach (range(13, 0) as $d) {
            $date     = now()->subDays($d);
            $labels[] = $date->format('d M');
            $data[]   = Order::where('agent_id', $agent->id)
                ->where('payment_status', 'success')
                ->whereDate('created_at', $date)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label'                => 'Orders',
                    'data'                 => $data,
                    'backgroundColor'      => 'rgba(37, 99, 235, 0.1)',
                    'borderColor'          => '#2563eb',
                    'borderWidth'          => 2,
                    'fill'                 => true,
                    'tension'              => 0.4,
                    'pointBackgroundColor' => '#2563eb',
                    'pointRadius'          => 4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
