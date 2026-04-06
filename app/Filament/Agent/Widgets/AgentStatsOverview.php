<?php

namespace App\Filament\Agent\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\WithdrawalRequest;
use Illuminate\Support\Facades\Auth;

class AgentStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $agent = Auth::user()->agent;

        if (!$agent) {
            return [];
        }

        // --- 1. BUSINESS ACTIVITY CALCULATIONS ---
        $totalOrders = Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->count();

        $totalCustomers = Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->distinct('beneficiary_number')
            ->count('beneficiary_number');

        // --- 2. EARNINGS CALCULATIONS ---
       $totalEarnings = (float) Order::where('agent_id', $agent->id)
    ->where('payment_status', 'success')
    ->sum('agent_profit');

        // --- 3. WITHDRAWAL CALCULATIONS ---
        $totalWithdrawn = (float) WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'approved')
            ->sum('amount');

        $pendingAmount = (float) WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'pending')
            ->sum('amount');

        $totalRejected = (float) WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'rejected')
            ->sum('amount');

        $rejectedCount = WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'rejected')
            ->count();

                    // Add gifts
            $totalGifts = (float) $agent->gifts()->sum('amount');
            $totalEarnings += $totalGifts;

        // --- 4. BALANCE CALCULATION ---
        // Formula: Total Profit - (Money already paid out + Money currently in pending queue)
        $availableToWithdraw = $totalEarnings - ($totalWithdrawn + $pendingAmount);
        $availableToWithdraw = max(0, $availableToWithdraw);

        // --- 5. CHART DATA (Last 7 Days) ---
        $last7DaysEarnings = collect(range(6, 0))->map(fn($d) =>
            (float) Order::where('agent_id', $agent->id)
                ->where('payment_status', 'success')
                ->whereDate('created_at', now()->subDays($d))
                ->sum('agent_profit')
        )->toArray();

        return [
            // ROW 1: General Business
            Stat::make('Total Orders', number_format($totalOrders))
                ->description('Successful orders')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('primary'),

            Stat::make('Customers', number_format($totalCustomers))
                ->description('Unique beneficiaries')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('info'),



            // Optional: Add a 6th stat for Total Earnings (Profit) with a chart
            Stat::make('Total Earnings', 'GHS ' . number_format($totalEarnings, 2))
                ->description('Total profit from orders')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->chart($last7DaysEarnings)
                ->color('primary'),


            // ROW 2: Financials
            Stat::make('Available to Withdraw', 'GHS ' . number_format($availableToWithdraw, 2))
                ->description('Current wallet balance (including gifts)')
                ->descriptionIcon('heroicon-o-wallet')
                ->chart($last7DaysEarnings)
                ->color('success'),

            Stat::make('Total Withdrawn', 'GHS ' . number_format($totalWithdrawn, 2))
                ->description('Total successfully paid out')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('info'),

            Stat::make('Pending Requests', 'GHS ' . number_format($pendingAmount, 2))
                ->description('Awaiting approval')
                ->descriptionIcon('heroicon-o-clock')
                ->color($pendingAmount > 0 ? 'warning' : 'gray'),

            Stat::make('Total Rejected', 'GHS ' . number_format($totalRejected, 2))
                ->description($rejectedCount . ' request(s) declined')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color($totalRejected > 0 ? 'danger' : 'gray'),


        ];
    }
}
