<?php

namespace App\Livewire\Agent;

use Livewire\Component;
use App\Models\Order;
use App\Models\WithdrawalRequest;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action as NotificationAction;



class WithdrawalModal extends Component
{
     public bool $show = false;
    public string $mobile = '';
    public string $amount = '';
    public string $note = '';
    public float $totalEarnings = 0;


   protected $listeners = [
    'openWithdrawalModal' => 'open',
];


    public function mount()
    {
        $this->calculateEarnings();
    }

    public function calculateEarnings()
    {
        $agent = auth()->user()->agent;
        if ($agent) {
            $this->totalEarnings = (float) Order::where('agent_id', $agent->id)
                ->where('payment_status', 'success')
                ->sum('agent_profit');
        }
    }

       public function openWithdrawalModal()
    {
        $this->open();
    }

    public function open()
    {
        $agent = auth()->user()->agent;

        $this->calculateEarnings();

        // Check pending
        $hasPending = WithdrawalRequest::where('agent_id', $agent->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            Notification::make()
                ->title('⏳ Pending Request Exists')
                ->body('You already have a pending withdrawal.')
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

        $this->mobile = '';
        $this->amount = '';
        $this->note = '';
        $this->show = true;
    }

    public function close()
    {
        $this->show = false;
        $this->mobile = '';
        $this->amount = '';
        $this->note = '';
    }

    public function withdrawAll()
    {
        $this->amount = $this->totalEarnings;
    }

    public function submit()
    {
        $agent = auth()->user()->agent;

        // Validate
        if (empty($this->mobile) || !preg_match('/^0[0-9]{9}$/', $this->mobile)) {
            Notification::make()->title('Invalid mobile number')->danger()->send();
            return;
        }

        if (empty($this->amount) || !is_numeric($this->amount) || (float)$this->amount <= 0) {
            Notification::make()->title('Invalid amount')->danger()->send();
            return;
        }

        if ((float)$this->amount > $this->totalEarnings) {
            Notification::make()->title('Insufficient earnings')->danger()->send();
            return;
        }

        // Create
        $withdrawal = WithdrawalRequest::create([
            'agent_id' => $agent->id,
            'amount' => (float)$this->amount,
            'mobile_number' => $this->mobile,
            'notes' => $this->note ?: null,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        // Notify admins
        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            Notification::make()
                ->title('💰 New Withdrawal Request!')
                ->body(auth()->user()->name . ' requests GHS ' . number_format($withdrawal->amount, 2) . ' → MoMo: ' . $this->mobile)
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

        $this->close();

        Notification::make()
            ->title('✅ Request Submitted!')
            ->body('Withdrawal of GHS ' . number_format($withdrawal->amount, 2) . ' submitted.')
            ->success()
            ->send();

        $this->dispatch('$refresh');
    }


    public function render()
    {
        return view('livewire.agent.withdrawal-modal');
    }
}
