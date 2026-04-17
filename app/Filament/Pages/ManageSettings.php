<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Notifications\Notification;
use BackedEnum;
use Filament\Schemas\Components\Section as ComponentsSection;
use UnitEnum;

class ManageSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Settings';
    protected static UnitEnum|string|null $navigationGroup = 'Configuration';
    protected static ?string $title = 'Settings';
    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.manage-settings';

    public ?string $afa_price = null;

    public function mount(): void
    {
        $this->afa_price = Setting::get('afa_price', '13.00');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ComponentsSection::make('AFA Registration')
                    ->description('Configure AFA registration settings.')
                    ->icon('heroicon-o-user-plus')
                    ->schema([
                        TextInput::make('afa_price')
                            ->label('AFA Registration Price (GHS)')
                            ->numeric()
                            ->prefix('GHS')
                            ->minValue(1)
                            ->step(0.01)
                            ->required()
                            ->helperText('This is the price customers pay for AFA registration.'),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::set('afa_price', $data['afa_price']);

        Notification::make()
            ->title('Settings saved successfully!')
            ->success()
            ->send();
    }
}
