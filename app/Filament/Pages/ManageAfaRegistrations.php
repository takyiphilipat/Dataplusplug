<?php

namespace App\Filament\Pages;

use App\Models\Afa;
use App\Models\Setting;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Cache;
use BackedEnum;
use UnitEnum;

class ManageAfaRegistrations extends Page implements HasTable, HasSchemas
{
    use InteractsWithTable, InteractsWithSchemas;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationLabel = 'AFA Registrations';
    protected static UnitEnum|string|null $navigationGroup = 'Configuration';
    protected static ?string $title = 'AFA Registrations';
    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.manage-afa-registrations';

    public ?string $afa_price = null;

    public function mount(): void
    {
        $this->afa_price = Setting::get('afa_price', '13.00');
    }

    protected function getForms(): array
    {
        return ['priceForm'];
    }

    public function priceForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Base AFA Registration Price')
                    ->description('This is the minimum price customers pay. Agents can set prices above this to earn profit.')
                    ->icon('heroicon-o-tag')
                    ->schema([
                        TextInput::make('afa_price')
                            ->label('Base Price (GHS)')
                            ->numeric()
                            ->prefix('GHS')
                            ->minValue(1)
                            ->step(0.01)
                            ->required()
                            ->helperText('Current price: GHS ' . number_format(Setting::get('afa_price', 13.00), 2)),
                    ]),
            ]);
    }

    public function savePrice(): void
    {
        $data = $this->priceForm->getState();

        Setting::set('afa_price', $data['afa_price']);
        Cache::forget('setting_afa_price');

        $this->afa_price = $data['afa_price'];

        Notification::make()
            ->title('Base AFA price updated to GHS ' . number_format($data['afa_price'], 2))
            ->success()
            ->send();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Afa::query()->latest())
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->width('60px'),

                TextColumn::make('name')
                    ->label('Full Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone_number')
                    ->label('Phone')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Phone copied!'),

                TextColumn::make('ghana_card_number')
                    ->label('Ghana Card')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Ghana Card copied!'),

                TextColumn::make('location')
                    ->label('Location')
                    ->searchable(),

                TextColumn::make('referral_code')
                    ->label('Agent')
                    ->searchable()
                    ->badge()
                    ->color('warning')
                    ->default('Direct'),

                TextColumn::make('base_price')
                    ->label('Base Price')
                    ->money('GHS')
                    ->sortable()
                    ->color('gray'),

                TextColumn::make('amount')
                    ->label('Paid')
                    ->money('GHS')
                    ->sortable(),

                TextColumn::make('agent_profit')
                    ->label('Agent Profit')
                    ->money('GHS')
                    ->color('success')
                    ->default('GHS 0.00'),

                TextColumn::make('date_of_birth')
                    ->label('Date of Birth')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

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
                    ->label('Payment Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid'    => 'Paid',
                        'failed'  => 'Failed',
                    ]),

                SelectFilter::make('registration_status')
                    ->label('Registration Status')
                    ->options([
                        'pending'   => 'Pending',
                        'completed' => 'Completed',
                        'failed'    => 'Failed',
                    ]),
            ])
            ->actions([
                Action::make('complete')
                    ->label('Mark Completed')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Afa $record): bool =>
                        $record->payment_status === 'paid' &&
                        $record->registration_status === 'pending'
                    )
                    ->requiresConfirmation()
                    ->modalHeading('Mark as Completed')
                    ->modalDescription('Confirm that this AFA registration has been completed.')
                    ->action(function (Afa $record): void {
                        $record->update(['registration_status' => 'completed']);
                        Notification::make()
                            ->title("Registration for {$record->name} marked as completed.")
                            ->success()
                            ->send();
                    }),

                Action::make('fail')
                    ->label('Mark Failed')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Afa $record): bool =>
                        $record->registration_status === 'pending'
                    )
                    ->requiresConfirmation()
                    ->modalHeading('Mark as Failed')
                    ->modalDescription('Are you sure you want to mark this registration as failed?')
                    ->action(function (Afa $record): void {
                        $record->update(['registration_status' => 'failed']);
                        Notification::make()
                            ->title("Registration for {$record->name} marked as failed.")
                            ->danger()
                            ->send();
                    }),

                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(fn (Afa $record): string => "AFA Registration — {$record->name}")
                    ->modalContent(fn (Afa $record) => view(
                        'filament.pages.afa-detail-modal',
                        ['afa' => $record]
                    ))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc');
    }
}
