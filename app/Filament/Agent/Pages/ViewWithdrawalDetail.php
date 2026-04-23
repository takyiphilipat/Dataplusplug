<?php

namespace App\Filament\Agent\Pages;

use App\Models\WithdrawalRequest;
use Filament\Pages\Page;
use BackedEnum;

class ViewWithdrawalDetail extends Page
{
    protected static bool $shouldRegisterNavigation = false; // hidden from sidebar
    protected static ?string $title = 'Withdrawal Detail';
    protected string $view = 'filament.agent.pages.view-withdrawal-detail';

    public WithdrawalRequest $record;

    public function mount(): void
{
    $id    = request()->query('id');
    $agent = auth()->user()->agent;

    abort_unless($id, 404);

    // Only allow agent to view their own records
    $this->record = WithdrawalRequest::where('id', $id)
        ->where('agent_id', $agent->id)
        ->firstOrFail();
}
}
