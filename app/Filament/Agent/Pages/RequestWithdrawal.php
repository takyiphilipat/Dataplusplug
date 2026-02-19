<?php

namespace App\Filament\Agent\Pages;

use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action as NotificationAction;
use App\Models\Order;
use App\Models\WithdrawalRequest;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;

class RequestWithdrawal extends Page implements HasForms
{
    use InteractsWithForms;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Request Withdrawal';
    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.agent.pages.request-withdrawal';

    public ?array $data = [];
    public float $totalEarnings = 0;
    public ?WithdrawalRequest $pendingRequest = null;

    public function mount(): void
    {
        $agent = auth()->user()->agent;

        $this->totalEarnings = (float) Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->sum('agent_profit');

        $this->pendingRequest = WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'pending')
            ->first();

        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Wizard::make([
                Step::make('Withdrawal Information')
                    ->description('Enter your withdrawal details')
                    ->schema([
                        Forms\Components\Placeholder::make('available')
                            ->label('Available Balance')
                            ->content(fn () => 'GHS ' . number_format($this->totalEarnings, 2))
                            ->extraAttributes(['class' => 'text-2xl font-bold text-success-600']),

                        Forms\Components\TextInput::make('mobile_number')
                            ->label('Mobile Money Number')
                            ->placeholder('0241234567')
                            ->tel()
                            ->required()
                            ->maxLength(10)
                            ->minLength(10)
                            ->regex('/^0[0-9]{9}$/')
                            ->validationMessages([
                                'regex' => 'Please enter a valid 10-digit mobile number starting with 0',
                            ])
                            ->prefix('🇬🇭'),

                        Forms\Components\TextInput::make('amount')
                            ->label('Withdrawal Amount')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->maxValue($this->totalEarnings)
                            ->prefix('GHS')
                            ->step(0.01)
                            ->helperText('Maximum: GHS ' . number_format($this->totalEarnings, 2))
                            ->suffix(
                                Action::make('withdrawAll')
                                    ->label('Withdraw All')
                                    ->action(function (Set $set) {
                                        $set('amount', $this->totalEarnings);
                                    })
                            ),

                        Forms\Components\Textarea::make('notes')
                            ->label('Notes (Optional)')
                            ->placeholder('Any additional information...')
                            ->rows(3)
                            ->maxLength(500),
                    ]),

               Step::make('Confirm')
                    ->description('Review before submitting')
                    ->schema([
                        Forms\Components\Placeholder::make('summary')
                            ->label('Summary')
                            ->content(fn () => 'You are requesting GHS ' . number_format($this->data['amount'] ?? 0, 2)),
                    ]),
            ]),
        ])->statePath('data');
    }

    public function submit(): void
    {
        $agent = auth()->user()->agent;

        if ($this->pendingRequest) {
            Notification::make()
                ->title('⏳ Pending Request Exists')
                ->body('You already have a pending withdrawal request.')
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

        $data = $this->form->getState();

        $withdrawal = WithdrawalRequest::create([
            'agent_id' => $agent->id,
            'amount' => $data['amount'],
            'mobile_number' => $data['mobile_number'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            Notification::make()
                ->title('💰 New Withdrawal Request!')
                ->body(
                    auth()->user()->name . ' requests GHS ' .
                    number_format($withdrawal->amount, 2) .
                    ' → MoMo: ' . $data['mobile_number']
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

        Notification::make()
            ->title('✅ Request Submitted!')
            ->body('Your withdrawal request of GHS ' . number_format($withdrawal->amount, 2) . ' has been submitted.')
            ->success()
            ->duration(8000)
            ->send();

        redirect()->route('filament.agent.pages.request-withdrawal');
    }

    public function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Agent\Widgets\AgentStatsOverview::class,
        ];
    }
}
