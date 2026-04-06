<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;


class GiftReceivedNotification extends Notification
{
    public function __construct(public $amount) {}

    public function via($notifiable)
    {
        return ['database']; // you can add 'mail' later
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "You received a gift of GHS {$this->amount}",
            'amount' => $this->amount,
        ];
    }
}
