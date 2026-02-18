<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class CustomAccountWidget extends Widget
{
    protected static ?int $sort = 99;

    protected string $view = 'filament.widgets.custom-account-widget';
}
