<?php

namespace App\Filament\Agent\Pages;

use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use App\Models\Order;
use App\Models\WithdrawalRequest;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Support\HtmlString;


class RequestWithdrawal extends Page implements HasForms
{
    use InteractsWithForms;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Request Withdrawal';
    protected static ?int $navigationSort = 4;
    protected string $view = 'filament.agent.pages.request-withdrawal';

    public ?array $data = [];
    public float $totalEarnings = 0;
    public float $pendingAmount = 0;
    public float $availableToWithdraw = 0;

    public function mount(): void
    {
        $this->refreshBalances();

        // Auto-fill the MoMo number with the agent's profile mobile number
        $this->form->fill([
            'mobile_number' => auth()->user()->agent->mobile ?? '',
        ]);
    }

    protected function refreshBalances(): void
    {
        $agent = auth()->user()->agent;
        if (!$agent) return;


            $profit = (float) Order::where('agent_id', $agent->id)
        ->where('payment_status', 'success')
        ->sum('agent_profit');

    $gifts = (float) $agent->gifts()->sum('amount');

    $this->totalEarnings = $profit + $gifts;

        $this->pendingAmount = (float) WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'pending')
            ->sum('amount');

        $totalPaid = (float) WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'approved')
            ->sum('amount');

        $this->availableToWithdraw = $this->totalEarnings - ($totalPaid + $this->pendingAmount);
        if ($this->availableToWithdraw < 0) $this->availableToWithdraw = 0;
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
                \Filament\Forms\Components\Placeholder::make('processing_notice')
                    ->label('📌 Processing Schedule')
                    ->content('Kindly note: All withdrawal requests are processed every Friday. Ensure your details are correct before submitting.')
                    ->extraAttributes(['class' => 'text-sm text-amber-600 dark:text-amber-400 font-medium']),

                \Filament\Forms\Components\Placeholder::make('available_display')
                    ->label('Current Available Balance')
                    ->content(fn () => 'GHS ' . number_format($this->availableToWithdraw, 2)),

                \Filament\Forms\Components\TextInput::make('mobile_number')
                    ->label('Mobile Money Number')
                    ->placeholder('024XXXXXXX')
                    ->required()
                    ->numeric() // Ensures only numbers
                   ->length(10) // Must be exactly 10 digits

                   ->validationMessages([
                            'length' => 'The MoMo number must be exactly 10 digits.',
                            'startsWith' => 'The number must start with 0.',
                        ])
                    ->helperText('Enter the specific number you want to receive this payment on.'),



                   Textarea::make('notes')
    ->label('Payment Network / Receiver Name')
    ->helperText('Enter your network (MTN, Vodafone, AirtelTigo) and receiver name')
    ->placeholder('e.g. MTN - John Doe')
    ->rows(3)
    ->maxLength(255)
    ->columnSpanFull(),






                \Filament\Forms\Components\TextInput::make('amount')
                    ->label('Amount to Withdraw')
                    ->numeric()
                    ->required()
                    ->minValue(20) // Minimum withdrawal amount
                    ->maxValue(fn () => $this->availableToWithdraw)
                    ->prefix('GHS')
                    ->helperText('Maximum: GHS ' . number_format($this->availableToWithdraw, 2)),
            ])
            ->statePath('data');



    }

    // app/Filament/Agent/Pages/RequestWithdrawal.php

public function submit(): void
{
    $state = $this->form->getState();
    $agent = auth()->user()->agent;
    $this->refreshBalances();

    if ((float)$state['amount'] > $this->availableToWithdraw) {
         \Filament\Notifications\Notification::make()
            ->title('Insufficient Balance')
            ->danger()
            ->send();
         return;
    }

    $withdrawal = \App\Models\WithdrawalRequest::create([
        'agent_id' => $agent->id,
        'amount' => $state['amount'],
        'mobile_number' => $state['mobile_number'],
        'status' => 'pending',
        'notes' => $state['notes'] ?? null,
        'requested_at' => now(),
    ]);

    $admins = \App\Models\User::where('is_admin', true)->get();

    // This uses the specific Filament Notification Action
    \Filament\Notifications\Notification::make()
        ->title('New Withdrawal Request')
        ->body(auth()->user()->name . " has requested GHS " . number_format($state['amount'], 2))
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

    \Filament\Notifications\Notification::make()
        ->title('Withdrawal Requested Successfully')
        ->success()
        ->send();

    $this->data['amount'] = null;
    $this->refreshBalances();
}
}
