<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\ProductsChart;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use App\Filament\Pages\ProviderBalancePage;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->sidebarWidth('228px')
            ->sidebarFullyCollapsibleOnDesktop(true)
            ->path('admin')
            ->brandName(fn () => new HtmlString('<span class="sr-only"></span>'))
            ->colors([
                'primary' => Color::Blue,
            ])
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                fn () => new HtmlString('
                    <div class="flex items-center ml-4">
                        <span class="text-sm font-medium text-gray-500">Welcome, </span>
                        <span class="ml-1 text-sm font-bold text-blue-600 dark:text-blue-400 uppercase tracking-tight">
                            ' . auth()->user()?->name . '
                        </span>
                    </div>
                '),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => new HtmlString('
                    <meta http-equiv="Content-Security-Policy" content="
                        default-src \'self\';
                        script-src \'self\' \'unsafe-inline\' \'unsafe-eval\'
                            https://www.googletagmanager.com
                            https://www.google-analytics.com
                            https://cdn.jsdelivr.net;
                        style-src \'self\' \'unsafe-inline\'
                            https://fonts.googleapis.com
                            https://cdn.jsdelivr.net
                            https://rsms.me;
                        font-src \'self\'
                            https://fonts.gstatic.com
                            https://rsms.me
                            data:;
                        img-src \'self\' data: https:;
                        connect-src \'self\'
                            https://www.google-analytics.com
                            https://vjaydataplus.store;
                        frame-src \'none\';
                        object-src \'none\';
                    ">

                    <style>
                        .fi-topbar {
                            background-color: rgba(239, 246, 255, 0.6) !important;
                            backdrop-filter: blur(12px);
                            border-bottom: 2px solid #3b82f6 !important;
                        }
                        .dark .fi-topbar {
                            background-color: rgba(30, 41, 59, 0.7) !important;
                            border-bottom: 2px solid #2563eb !important;
                        }
                        .fi-topbar-item-button { color: #1e40af !important; }
                        .dark .fi-topbar-item-button { color: #93c5fd !important; }
                    </style>

                    <!-- Google Analytics -->
                    <script async src="https://www.googletagmanager.com/gtag/js?id=G-S0WQN1R62R"></script>
                    <script>
                        window.dataLayer = window.dataLayer || [];
                        function gtag(){dataLayer.push(arguments);}
                        gtag(\'js\', new Date());
                        gtag(\'config\', \'G-S0WQN1R62R\');
                    </script>
                ')
            )
            ->databaseNotifications()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->pages([
                Dashboard::class,
                ProviderBalancePage::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                StatsOverview::class,
                ProductsChart::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->authGuard('web');
    }
}
