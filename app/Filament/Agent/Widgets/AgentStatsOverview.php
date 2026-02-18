<?php

namespace App\Filament\Agent\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\AgentProductProfit;
use App\Models\WithdrawalRequest;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action as NotificationAction;

class AgentStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';


    // Modal state
    public bool $showModal = false;
    public string $withdrawalMobile = '';
    public float|string $withdrawalAmount = '';
    public string $withdrawalNote = '';
    public float $totalEarnings = 0;

    public function mount(): void
    {
        $agent = auth()->user()->agent;
        if ($agent) {
            $this->totalEarnings = (float) Order::where('agent_id', $agent->id)
                ->where('payment_status', 'success')
                ->sum('agent_profit');
        }
    }

    public function openModal(): void
    {
        $agent = auth()->user()->agent;

        // Refresh earnings
        $this->totalEarnings = (float) Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->sum('agent_profit');

        // Check pending
        $hasPending = WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            Notification::make()
                ->title('⏳ Pending Request Exists')
                ->body('You already have a pending withdrawal. Wait for admin to process it.')
                ->warning()
                ->send();
            return;
        }

        if ($this->totalEarnings <= 0) {
            Notification::make()
                ->title('No Earnings')
                ->body('You have no earnings to withdraw.')
                ->danger()
                ->send();
            return;
        }

        $this->withdrawalMobile = '';
        $this->withdrawalAmount = '';
        $this->withdrawalNote = '';
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->withdrawalMobile = '';
        $this->withdrawalAmount = '';
        $this->withdrawalNote = '';
    }

    public function withdrawAll(): void
    {
        $this->withdrawalAmount = $this->totalEarnings;
    }

    public function submitWithdrawal(): void
    {
        $agent = auth()->user()->agent;

        // Validate mobile
        if (empty($this->withdrawalMobile)) {
            Notification::make()
                ->title('Mobile number required')
                ->danger()
                ->send();
            return;
        }

        if (!preg_match('/^0[0-9]{9}$/', $this->withdrawalMobile)) {
            Notification::make()
                ->title('Invalid mobile number')
                ->body('Enter a valid 10-digit number starting with 0')
                ->danger()
                ->send();
            return;
        }

        // Validate amount
        if (empty($this->withdrawalAmount) || !is_numeric($this->withdrawalAmount) || (float)$this->withdrawalAmount <= 0) {
            Notification::make()
                ->title('Invalid amount')
                ->body('Please enter a valid amount')
                ->danger()
                ->send();
            return;
        }

        if ((float)$this->withdrawalAmount > $this->totalEarnings) {
            Notification::make()
                ->title('Insufficient earnings')
                ->body('Max withdrawal: GHS ' . number_format($this->totalEarnings, 2))
                ->danger()
                ->send();
            return;
        }

        // Create withdrawal
        $withdrawal = WithdrawalRequest::create([
            'agent_id' => $agent->id,
            'amount' => (float)$this->withdrawalAmount,
            'mobile_number' => $this->withdrawalMobile,
            'notes' => $this->withdrawalNote ?: null,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        // Notify admins
        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            Notification::make()
                ->title('💰 New Withdrawal Request!')
                ->body(
                    auth()->user()->name . ' requests GHS ' .
                    number_format($withdrawal->amount, 2) .
                    ' → MoMo: ' . $this->withdrawalMobile
                )
                ->icon('heroicon-o-banknotes')
                ->iconColor('warning')
                ->actions([
                    NotificationAction::make('view')
                        ->label('View Request')
                        ->url(route('filament.admin.resources.withdrawal-requests.index'))
                        ->markAsRead(),
                ])
                ->sendToDatabase($admin);
        }

        $this->closeModal();

        Notification::make()
            ->title('✅ Request Submitted!')
            ->body('Withdrawal of GHS ' . number_format($withdrawal->amount, 2) . ' submitted successfully.')
            ->success()
            ->duration(6000)
            ->send();
    }

    protected function getStats(): array
    {
        $agent = auth()->user()->agent;

        if (!$agent) return [];

        $totalOrders = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->count();
        $todayOrders = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->whereDate('created_at', today())->count();
        $monthOrders = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $totalCustomers = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->distinct('beneficiary_number')->count('beneficiary_number');
        $totalEarnings = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->sum('agent_profit');
        $monthEarnings = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('agent_profit');
        $todayEarnings = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->whereDate('created_at', today())->sum('agent_profit');
        $lastMonthEarnings = Order::where('agent_id', $agent->id)->where('payment_status', 'success')->whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year)->sum('agent_profit');
        $profitMargins = AgentProductProfit::where('agent_id', $agent->id)->count();
        $hasPendingWithdrawal = WithdrawalRequest::where('agent_id', $agent->id)->where('status', 'pending')->exists();

        $earningsChange = $lastMonthEarnings > 0 ? (($monthEarnings - $lastMonthEarnings) / $lastMonthEarnings) * 100 : 0;
        $earningsChangeText = ($earningsChange >= 0 ? '+' : '') . number_format($earningsChange, 1) . '% from last month';

        $last7DaysOrders = collect(range(6, 0))->map(fn($d) => Order::where('agent_id', $agent->id)->where('payment_status', 'success')->whereDate('created_at', now()->subDays($d))->count())->toArray();
        $last7DaysEarnings = collect(range(6, 0))->map(fn($d) => (float)Order::where('agent_id', $agent->id)->where('payment_status', 'success')->whereDate('created_at', now()->subDays($d))->sum('agent_profit'))->toArray();

        $withdrawalDesc = $hasPendingWithdrawal ? '⏳ Withdrawal pending approval' : '👆 Click to withdraw earnings';
        $withdrawalColor = $hasPendingWithdrawal ? 'warning' : 'success';

        return [
            Stat::make("Today's Orders", $todayOrders)
                ->description('Orders made today')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('primary')
                ->chart($last7DaysOrders),

            Stat::make('This Month Orders', number_format($monthOrders))
                ->description('Orders this month')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('info')
                ->chart($last7DaysOrders),

            Stat::make('Total Orders', number_format($totalOrders))
                ->description('All time successful orders')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success')
                ->chart($last7DaysOrders),

            Stat::make('Total Customers', number_format($totalCustomers))
                ->description('Unique customers served')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('warning'),

            Stat::make("Today's Earnings", 'GHS ' . number_format($todayEarnings, 2))
                ->description('Earned today')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success')
                ->chart($last7DaysEarnings),

            Stat::make('This Month', 'GHS ' . number_format($monthEarnings, 2))
                ->description($earningsChangeText)
                ->descriptionIcon($earningsChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down')
                ->color($earningsChange >= 0 ? 'success' : 'danger')
                ->chart($last7DaysEarnings),

           Stat::make('Total Earnings', 'GHS ' . number_format($totalEarnings, 2))
            ->description($withdrawalDesc)
            ->descriptionIcon('heroicon-o-arrow-up-tray')
            ->color($withdrawalColor)
            ->chart($last7DaysEarnings)
            ->extraAttributes([
               'wire:click' => '$dispatch("openWithdrawalModal")',
    'class' => 'cursor-pointer hover:opacity-75',
    'onclick' => 'console.log("Clicked Total Earnings!")'
            ]),

            Stat::make('Pending Withdrawals', WithdrawalRequest::where('agent_id', $agent->id)->where('status', 'pending')->count()),
            Stat::make('Profit Margins Set', $profitMargins)
                ->description('Products with your profit')
                ->descriptionIcon('heroicon-o-tag')
                ->color('primary'),
        ];
    }
}
