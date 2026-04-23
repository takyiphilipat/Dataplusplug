<?php

namespace App\Filament\Agent\Pages;

use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use App\Models\Order;
use App\Models\WithdrawalRequest;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Notifications\Notification;
use App\Models\Afa;
use App\Models\Setting;

class RequestWithdrawal extends Page implements HasForms
{
    use InteractsWithForms;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Request Withdrawal';
    protected static ?int $navigationSort = 4;
    protected string $view = 'filament.agent.pages.request-withdrawal';

    public ?array $data = [];
    public float $totalEarnings       = 0;
    public float $pendingAmount       = 0;
    public float $availableToWithdraw = 0;
    public float $chargeAmount        = 0; // ← NEW
    public float $netAmount           = 0; // ← NEW

    public function mount(): void
    {
        $this->refreshBalances();

        $this->form->fill([
            'mobile_number' => auth()->user()->agent->mobile ?? '',
        ]);

    }

protected function refreshBalances(): void
{
    $agent = auth()->user()->agent;
    if (! $agent) return;

    $profit = (float) Order::where('agent_id', $agent->id)
        ->where('payment_status', 'success')
        ->sum('agent_profit');

    $gifts = (float) $agent->gifts()->sum('amount');

    // ← Use stored agent_profit instead of calculating
    $afaProfit = (float) Afa::where('referral_code', $agent->referral_code)
        ->where('payment_status', 'paid')
        ->sum('agent_profit');

    $this->totalEarnings = $profit + $gifts + $afaProfit;

    $this->pendingAmount = (float) WithdrawalRequest::where('agent_id', $agent->id)
        ->where('status', 'pending')
        ->sum('amount');

    $totalPaid = (float) WithdrawalRequest::where('agent_id', $agent->id)
        ->where('status', 'approved')
        ->sum('net_amount');

    $this->availableToWithdraw = $this->totalEarnings - ($totalPaid + $this->pendingAmount);
    if ($this->availableToWithdraw < 0) $this->availableToWithdraw = 0;
}

    // ← NEW — called live as agent types amount
    public function calculateCharge(float $amount): void
    {
        if ($amount <= 0) {
            $this->chargeAmount = 0;
            $this->netAmount    = 0;
            return;
        }

        $this->chargeAmount = round($amount * 0.10, 2);
        $this->netAmount    = round($amount - $this->chargeAmount, 2);
    }

    protected function getStyles(): array
    {
        return [
            asset('assets/css/filament/RequestWithdrawal.css'),
        ];
    }

    public function form($form)
    {
        return $form
            ->schema([
                Placeholder::make('processing_notice')
                    ->label('📌 Processing Schedule')
                    ->content('Kindly note: All withdrawal requests are processed every Friday. Ensure your details are correct before submitting.')
                    ->extraAttributes(['class' => 'text-sm text-amber-600 dark:text-amber-400 font-medium']),

                Placeholder::make('available_display')
                    ->label('Current Available Balance')
                    ->content(fn () => 'GHS ' . number_format($this->availableToWithdraw, 2)),

                TextInput::make('mobile_number')
                    ->label('Mobile Money Number')
                    ->placeholder('024XXXXXXX')
                    ->required()
                    ->numeric()
                    ->length(10)
                    ->validationMessages([
                        'length' => 'The MoMo number must be exactly 10 digits.',
                    ])
                    ->helperText('Enter the specific number you want to receive this payment on.'),

                Textarea::make('notes')
                    ->label('Payment Network / Receiver Name')
                    ->helperText('Enter your network (MTN, Vodafone, AirtelTigo) and receiver name')
                    ->placeholder('e.g. MTN - John Doe')
                    ->rows(3)
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('amount')
                    ->label('Amount to Withdraw')
                    ->numeric()
                    ->required()
                    ->minValue(20)
                    ->maxValue(fn () => $this->availableToWithdraw)
                    ->prefix('GHS')
                    ->live()                                        // ← NEW
                    ->afterStateUpdated(function ($state) {         // ← NEW
                        $this->calculateCharge((float) ($state ?? 0));
                    })
                    ->helperText('Minimum: GHS 20.00 | Maximum: GHS ' . number_format($this->availableToWithdraw, 2)),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();
        $agent = auth()->user()->agent;
        $this->refreshBalances();

        $grossAmount = round((float) $state['amount'], 2);

        if ($grossAmount > $this->availableToWithdraw) {
            Notification::make()
                ->title('Insufficient Balance')
                ->danger()
                ->send();
            return;
        }

        $chargeAmount = round($grossAmount * 0.10, 2);
        $netAmount    = round($grossAmount - $chargeAmount, 2);

        WithdrawalRequest::create([
            'agent_id'      => $agent->id,
            'amount'        => $grossAmount,
            'charge_amount' => $chargeAmount, // ← stored in DB
            'net_amount'    => $netAmount,    // ← stored in DB
            'mobile_number' => $state['mobile_number'],
            'status'        => 'pending',
            'notes'         => $state['notes'] ?? null,
            'requested_at'  => now(),
        ]);

        // Notify admins
        $admins = User::where('is_admin', true)->get();

        Notification::make()
            ->title('New Withdrawal Request')
            ->body(
                auth()->user()->name .
                " requested GHS " . number_format($grossAmount, 2) .
                " | Charge: GHS " . number_format($chargeAmount, 2) .
                " | Net: GHS " . number_format($netAmount, 2)
            )
            ->icon('heroicon-o-banknotes')
            ->info()
            ->actions([
                Action::make('view')
                    ->label('View Requests')
                    ->color('info')
                    ->button()
                    ->url(route('filament.admin.resources.withdrawal-requests.index'))
                    ->markAsRead(),
            ])
            ->sendToDatabase($admins);

        // Notify agent
        Notification::make()
            ->title('Withdrawal Requested Successfully')
            ->body("You will receive GHS " . number_format($netAmount, 2) . " after the 10% service charge of GHS " . number_format($chargeAmount, 2) . ".")
            ->success()
            ->send();

        // Reset form
        $this->data['amount'] = null;
        $this->chargeAmount   = 0;
        $this->netAmount      = 0;
        $this->refreshBalances();
    }
}
