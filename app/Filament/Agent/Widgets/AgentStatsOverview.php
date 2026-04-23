<?php

namespace App\Filament\Agent\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\WithdrawalRequest;
use App\Models\Afa;
use App\Models\Setting;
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

    // --- 1. ORDERS ---
    $totalOrders = Order::where('agent_id', $agent->id)
        ->where('payment_status', 'success')
        ->count();

    $totalCustomers = Order::where('agent_id', $agent->id)
        ->where('payment_status', 'success')
        ->distinct('beneficiary_number')
        ->count('beneficiary_number');

    $orderProfit = (float) Order::where('agent_id', $agent->id)
        ->where('payment_status', 'success')
        ->sum('agent_profit');

    // --- 2. GIFTS ---
    $totalGifts = (float) $agent->gifts()->sum('amount');

    // --- 3. AFA PROFIT ---
    $afaBasePrice = (float) Setting::get('afa_price', 13.00);
  
   $afaCount  = Afa::where('referral_code', $agent->referral_code)
    ->where('payment_status', 'paid')
    ->count();

$afaProfit = (float) Afa::where('referral_code', $agent->referral_code)
    ->where('payment_status', 'paid')
    ->sum('agent_profit'); // ← just read from DB

    // --- 4. TOTAL EARNINGS (all sources) ---
    $totalEarnings = $orderProfit + $totalGifts + $afaProfit;

    // --- 5. WITHDRAWALS ---
    $totalWithdrawn = (float) WithdrawalRequest::where('agent_id', $agent->id)
        ->where('status', 'approved')
        ->sum('net_amount'); // ← use net_amount not amount

    $pendingAmount = (float) WithdrawalRequest::where('agent_id', $agent->id)
        ->where('status', 'pending')
        ->sum('amount');

    $totalRejected = (float) WithdrawalRequest::where('agent_id', $agent->id)
        ->where('status', 'rejected')
        ->sum('amount');

    $rejectedCount = WithdrawalRequest::where('agent_id', $agent->id)
        ->where('status', 'rejected')
        ->count();

    // --- 6. AVAILABLE BALANCE ---
    $availableToWithdraw = max(0, $totalEarnings - ($totalWithdrawn + $pendingAmount));

    // --- 7. CHART (last 7 days order profit) ---
    $last7DaysEarnings = collect(range(6, 0))->map(fn($d) =>
        (float) Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->whereDate('created_at', now()->subDays($d))
            ->sum('agent_profit')
    )->toArray();

    return [
        Stat::make('Total Orders', number_format($totalOrders))
            ->description('Successful orders')
            ->descriptionIcon('heroicon-o-shopping-bag')
            ->color('primary'),

        Stat::make('Customers', number_format($totalCustomers))
            ->description('Unique beneficiaries')
            ->descriptionIcon('heroicon-o-user-group')
            ->color('info'),

        Stat::make('Total Earnings', 'GHS ' . number_format($totalEarnings, 2))
            ->description(
                'Orders: GHS ' . number_format($orderProfit, 2) .
                ' | AFA: GHS ' . number_format($afaProfit, 2) .
                ' | Gifts: GHS ' . number_format($totalGifts, 2)
            )
            ->descriptionIcon('heroicon-o-currency-dollar')
            ->chart($last7DaysEarnings)
            ->color('primary'),

        Stat::make('Available to Withdraw', 'GHS ' . number_format($availableToWithdraw, 2))
            ->description('Current wallet balance')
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

        Stat::make('AFA Registrations', $afaCount)
            ->description('GHS ' . number_format($afaProfit, 2) . ' profit from AFA')
            ->descriptionIcon('heroicon-o-identification')
            ->color($afaCount > 0 ? 'success' : 'gray'),
    ];
}
}
