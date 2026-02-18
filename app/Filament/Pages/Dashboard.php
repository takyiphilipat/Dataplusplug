<?php

namespace App\Filament\Agent\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Agent\Widgets\AgentStatsOverview;
use BackedEnum;
use Illuminate\Contracts\View\View;

class Dashboard extends BaseDashboard
{
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'My Dashboard';

    public function getWidgets(): array
    {
        return [
            AgentStatsOverview::class,
        ];
    }

    public function getColumns(): array|int
    {
        return 2;
    }
    public function render(): View
{
    return view('filament.pages.dashboard', [
        'widgets' => $this->getWidgets(),
    ]);
}

 public function getFooterWidgets(): array
    {
        return [
            \App\Livewire\Agent\WithdrawalModal::class,
        ];
    }
}
