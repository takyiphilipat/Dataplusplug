<?php

namespace App\Filament\Agent\Pages;

use App\Models\Afa;
use App\Models\Setting;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Schemas\Schema;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use BackedEnum;
use UnitEnum;

class ManageAfaPrice extends Page implements HasSchemas, HasTable
{
    use InteractsWithSchemas, InteractsWithTable;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationLabel = 'AFA';
    protected static UnitEnum|string|null $navigationGroup = 'My Business';
    protected static ?string $title = 'AFA Registrations & Price';
    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.agent.pages.manage-afa-price';

    public ?string $afa_price = null;
    public float $totalEarned = 0;
    public float $totalProfit = 0;
    public int   $totalCount  = 0;

    public function mount(): void
    {
        $agent = Auth::user()->agent;

        $this->afa_price = $agent->afa_price
            ?? Setting::get('afa_price', '13.00');

        $this->totalCount  = Afa::where('referral_code', $agent->referral_code)
            ->where('payment_status', 'paid')
            ->count();

        $this->totalEarned = (float) Afa::where('referral_code', $agent->referral_code)
            ->where('payment_status', 'paid')
            ->sum('amount');

        $this->totalProfit = (float) Afa::where('referral_code', $agent->referral_code)
            ->where('payment_status', 'paid')
            ->sum('agent_profit');
    }

    public function form(Schema $schema): Schema
    {
        $systemPrice = (float) Setting::get('afa_price', 13.00);

        return $schema
            ->components([
                Section::make('My AFA Selling Price')
                    ->description('Set the price your customers pay when registering via your link.')
                    ->icon('heroicon-o-tag')
                    ->schema([
                        TextInput::make('afa_price')
                            ->label('Your AFA Price (GHS)')
                            ->numeric()
                            ->prefix('GHS')
                            ->minValue($systemPrice)
                            ->step(0.01)
                            ->required()
                            ->helperText(
                                'Minimum: GHS ' . number_format($systemPrice, 2) .
                                ' | Your profit per registration: GHS ' .
                                number_format($this->getProfit(), 2)
                            ),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data        = $this->form->getState();
        $systemPrice = (float) Setting::get('afa_price', 13.00);
        $newPrice    = (float) $data['afa_price'];

        if ($newPrice < $systemPrice) {
            Notification::make()
                ->title('Price cannot be less than GHS ' . number_format($systemPrice, 2))
                ->danger()
                ->send();
            return;
        }

        Auth::user()->agent->update(['afa_price' => $newPrice]);
        Cache::forget('setting_afa_price');

        $this->afa_price = $newPrice;

        Notification::make()
            ->title('AFA price updated to GHS ' . number_format($newPrice, 2))
            ->success()
            ->send();
    }

    public function getProfit(): float
    {
        $systemPrice = (float) Setting::get('afa_price', 13.00);
        $agentPrice  = (float) ($this->afa_price ?? $systemPrice);
        return max(0, $agentPrice - $systemPrice);
    }

    public function table(Table $table): Table
    {
        $agent = Auth::user()->agent;

        return $table
            ->query(
                Afa::query()
                    ->where('referral_code', $agent->referral_code)
                    ->latest()
            )
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->width('60px'),

                TextColumn::make('name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone_number')
                    ->label('Phone')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Copied!'),

                TextColumn::make('amount')
                    ->label('Amount Paid')
                    ->money('GHS')
                    ->sortable(),

                TextColumn::make('base_price')
                    ->label('Base Price')
                    ->money('GHS')
                    ->color('gray'),

                TextColumn::make('agent_profit')
                    ->label('Your Profit')
                    ->money('GHS')
                    ->color('success'),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid'    => 'success',
                        'pending' => 'warning',
                        'failed'  => 'danger',
                        default   => 'gray',
                    }),

                TextColumn::make('registration_status')
                    ->label('Registration')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'pending'   => 'warning',
                        'failed'    => 'danger',
                        default     => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid'    => 'Paid',
                        'failed'  => 'Failed',
                    ]),
                SelectFilter::make('registration_status')
                    ->options([
                        'pending'   => 'Pending',
                        'completed' => 'Completed',
                        'failed'    => 'Failed',
                    ]),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc');
    }
}
