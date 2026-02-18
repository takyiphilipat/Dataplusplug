<?php

namespace App\Filament\Agent\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class AgentProfile extends Page
{
    // use solid icon (s) instead of outline (o)
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-s-identification';

    protected string $view = 'filament.agent.pages.agent-profile';

    protected static ?string $navigationLabel = 'My Profile';

    protected static ?string $title = 'Agent Profile';

    protected static ?int $navigationSort = 1;

    public function getReferralUrl(): string
    {
        $agent = auth()->user()->agent;
        return url($agent->referral_code);
    }

    public function getReferralCode(): string
    {
        return auth()->user()->agent->referral_code;
    }

    public function getAgentData(): array
    {
        $agent = auth()->user()->agent;
        $user = auth()->user();

        return [
            'name' => $user->name,
            'email' => $user->email,
            'mobile' => $user->mobile ?? 'Not provided',
            'is_active' => $agent->is_active,
            'referral_code' => $agent->referral_code,
            'referral_url' => $this->getReferralUrl(),
            'total_orders' => $agent->orders()->where('payment_status', 'success')->count(),
            'total_customers' => $agent->orders()->where('payment_status', 'success')->distinct('beneficiary_number')->count('beneficiary_number'),
            'total_earnings' => $agent->orders()->where('payment_status', 'success')->sum('agent_profit'),
            'monthly_earnings' => $agent->orders()
                ->where('payment_status', 'success')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('agent_profit'),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('copyReferralLink')
                ->label('Copy Referral Link')
                // use solid clipboard icon
                ->icon('heroicon-s-clipboard-document')
                ->color('success')
                ->action(function () {
                    $url = $this->getReferralUrl();

                    $this->js("
                        navigator.clipboard.writeText('$url');
                    ");

                    Notification::make()
                        ->title('Referral link copied!')
                        ->success()
                        ->send();
                }),
        ];
    }
}
