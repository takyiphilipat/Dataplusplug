<?php
namespace App\Filament\Agent\Pages;

use Filament\Pages\Page;
use Illuminate\Notifications\DatabaseNotification;

class NotificationDetail extends Page
{
    protected static ?string $slug = 'notification-detail'; // no {id}
    protected static bool $shouldRegisterNavigation = false;
    protected string $view = 'filament.agent.pages.notification-detail';

    public ?DatabaseNotification $notification = null;

    public function mount(): void
    {
        $id = request()->query('id');

        abort_unless($id, 404);

        $this->notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $this->notification->markAsRead();
    }
}