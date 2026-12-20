<?php

namespace App\Notifications;

use App\Models\AgentDeduction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AgentDeductionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public AgentDeduction $deduction) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Balance Deduction')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('An amount of GHS ' . number_format($this->deduction->amount, 2) . ' has been deducted from your balance.')
            ->line('Reason: ' . ($this->deduction->reason ?? 'N/A'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'deduction_id' => $this->deduction->id,
            'amount' => $this->deduction->amount,
            'reason' => $this->deduction->reason,
            'message' => 'GHS ' . number_format($this->deduction->amount, 2) . ' was deducted from your balance.',
        ];
    }
}
