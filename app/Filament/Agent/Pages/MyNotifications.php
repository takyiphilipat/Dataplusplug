<?php
namespace App\Filament\Agent\Pages;

use Filament\Pages\Page;
use Illuminate\Notifications\DatabaseNotification;
use BackedEnum;

class MyNotifications extends Page
{
     protected static BackedEnum|string|null $navigationIcon ='heroicon-o-bell';
    protected static ?string $navigationLabel = 'Notifications';
    protected static ?int $navigationSort = 5;
    protected string $view = 'filament.agent.pages.my-notifications';

    public function getNotifications()
    {
        return auth()->user()
            ->notifications()
            ->latest()
            ->get();
    }

    public function markAllRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
    }
}
