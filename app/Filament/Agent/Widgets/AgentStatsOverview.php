<?php

namespace App\Filament\Agent\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\WithdrawalRequest;

class AgentStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $agent = auth()->user()->agent;

        if (!$agent) return [];

        // 1. Calculations - Orders
        $totalOrders = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->count();

        $totalCustomers = Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->distinct('beneficiary_number')
            ->count('beneficiary_number');

        // 2. Calculations - Earnings
        $totalEarnings = (float) Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->sum('agent_profit');

        $monthEarnings = Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('agent_profit');

        // 3. Calculations - Withdrawals
        $pendingWithdrawalAmount = (float) WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'pending')
            ->sum('amount');

        $pendingCount = WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'pending')
            ->count();

        $totalPaidOutCount = WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'approved')
            ->count();

        // 4. Charts Data
        $last7DaysOrders = collect(range(6, 0))->map(fn($d) =>
            Order::where('agent_id', $agent->id)
                ->where('payment_status', 'success')
                ->whereDate('created_at', now()->subDays($d))
                ->count()
        )->toArray();

        $last7DaysEarnings = collect(range(6, 0))->map(fn($d) =>
            (float)Order::where('agent_id', $agent->id)
                ->where('payment_status', 'success')
                ->whereDate('created_at', now()->subDays($d))
                ->sum('agent_profit')
        )->toArray();

        return [
            // Row 1: Business Activity
            Stat::make('Total Orders', number_format($totalOrders))
                ->description('Total successful orders')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->chart($last7DaysOrders)
                ->color('primary'),

            Stat::make('Total Customers', number_format($totalCustomers))
                ->description('Unique beneficiaries served')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('info'),

            Stat::make('Successful Withdrawals', $totalPaidOutCount)
                ->description('Total completed payouts')
                ->descriptionIcon('heroicon-o-check-badge')
                ->color('success'),

            // Row 2: Financial Performance
            Stat::make('Total Earnings', 'GHS ' . number_format($totalEarnings, 2))
                ->description('All time profit generated')
                ->descriptionIcon('heroicon-o-banknotes')
                ->chart($last7DaysEarnings)
                ->color('success'),

            Stat::make('This Month', 'GHS ' . number_format($monthEarnings, 2))
                ->description('Current month earnings')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('primary'),

            Stat::make('Pending Withdrawal', 'GHS ' . number_format($pendingWithdrawalAmount, 2))
                ->description($pendingCount . ' request(s) waiting')
                ->descriptionIcon('heroicon-o-clock')
                ->color($pendingCount > 0 ? 'warning' : 'gray'),
        ];
    }
}
