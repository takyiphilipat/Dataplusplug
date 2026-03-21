<?php

namespace App\Filament\Pages;

use App\Models\ProviderBalance;
use App\Models\ProviderTransaction;
use App\Services\NagonuService;
use Filament\Pages\Page;
use BackedEnum;
use UnitEnum;

class ProviderBalancePage extends Page
{
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-wallet';
    protected static ?string $navigationLabel = 'Provider Balance';
    protected static ?string $title           = 'Provider Balance';
    protected static UnitEnum|string|null $navigationGroup = 'Finance';
    protected static ?int $navigationSort     = 1;

    public function getView(): string
    {
        return 'filament.pages.provider-balance-page';
    }

    public float $localBalance = 0.00;
    public float $nagouBalance = 0.00;
    public string $lastUpdated = '';

    public function mount(): void
    {
        $this->refresh();
    }

    public function refresh(): void
    {
        // ✅ Always fetch live from Nagonu and auto sync local DB
        $this->nagouBalance = app(NagonuService::class)->getWalletBalance();
        $this->localBalance = $this->nagouBalance;
        ProviderBalance::first()->update(['balance' => $this->nagouBalance]);
        $this->lastUpdated  = now()->format('M d, Y h:i A');
    }
}
