<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WithdrawalRequestResource\Pages;
use App\Models\WithdrawalRequest;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Actions\BulkActionGroup;
use BackedEnum;
use Filament\Actions\Action as ActionsAction;
use Filament\Schemas\Components\Actions;
use Illuminate\Notifications\Action;
use UnitEnum;

class WithdrawalRequestResource extends Resource
{
    protected static ?string $model = WithdrawalRequest::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Withdrawal Requests';
    protected static UnitEnum|string|null $navigationGroup = 'Agent Management';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            \Filament\Forms\Components\TextInput::make('mobile_number')->disabled(),
            \Filament\Forms\Components\TextInput::make('amount')->prefix('GHS')->disabled(),
            \Filament\Forms\Components\Textarea::make('notes')->placeholder('Reason for rejection or payment reference'),
        ]);
    }
public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('agent.user.name')
                ->label('Agent')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('amount')
                ->label('Amount')
                ->money('GHS')
                ->description(fn ($record) => $record->notes)
                ->sortable()
                ->weight('bold')
                ->color('success'),

            Tables\Columns\TextColumn::make('charge_amount')
            ->label('Charge (10%)')
            ->money('GHS')
            ->sortable()
            ->color('danger'),

        Tables\Columns\TextColumn::make('net_amount')
            ->label('Net Payout')
            ->money('GHS')
            ->sortable()
            ->weight('bold')
            ->color('success'),

            Tables\Columns\TextColumn::make('mobile_number')
                ->label('MoMo Number')
                ->description('Payout line')
                ->copyable()
                ->icon('heroicon-m-phone')
                ->weight('bold')
                ->color('primary'),

            Tables\Columns\TextColumn::make('status')
                ->label('Status')
                ->badge()
                ->searchable()
                ->color(fn (string $state): string => match($state) {
                    'pending' => 'warning',
                    'approved' => 'success',
                    'rejected' => 'danger',
                    default => 'gray',
                }),

            Tables\Columns\TextColumn::make('requested_at')
                ->label('Requested')
                ->dateTime()
                ->sortable()
                ->since(),

            Tables\Columns\TextColumn::make('processed_at')
                ->label('Processed At')
                ->dateTime()
                ->placeholder('Pending Action')
                ->toggleable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']),
        ])
        ->actions([
           DeleteAction::make(),

            // APPROVE ACTION
            ActionsAction::make('approve')
                ->label('Approve')
                ->icon('heroicon-m-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn ($record) => $record->status === 'pending')
                ->action(function (WithdrawalRequest $record) {
                    $record->update([
                        'status' => 'approved',
                        'processed_at' => now(),
                    ]);

                    Notification::make()
                        ->title('Withdrawal Approved! 💸')
                        ->body("Your request for GHS " . number_format($record->amount, 2) . " has been paid.")
                        ->icon('heroicon-o-check-circle')
                        ->info()
                        ->sendToDatabase($record->agent->user);

                    Notification::make()->title('Approved & Agent Notified')->success()->send();
                }),

            // REJECT ACTION
            ActionsAction::make('reject')
                ->label('Reject')
                ->icon('heroicon-m-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->form([
                    \Filament\Forms\Components\Textarea::make('notes')
                        ->label('Rejection Reason')
                        ->required()
                ])
                ->visible(fn ($record) => $record->status === 'pending')
                ->action(function (WithdrawalRequest $record, array $data) {
                    $record->update([
                        'status' => 'rejected',
                        'notes' => $data['notes'],
                        'processed_at' => now(),
                    ]);

                    Notification::make()
                        ->title('Withdrawal Rejected')
                        ->body("Your request for GHS " . number_format($record->amount, 2) . " was not approved.")
                        ->icon('heroicon-o-x-circle')
                        ->info()
                        ->sendToDatabase($record->agent->user);

                    Notification::make()->title('Rejected & Agent Notified')->danger()->send();
                }),
        ])
        ->bulkActions([
            BulkActionGroup::make([
             DeleteBulkAction::make(),
            ]),
        ])
        ->defaultSort('requested_at', 'desc');
}

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWithdrawalRequests::route('/'),
        ];
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return true; }

    public static function getNavigationBadge(): ?string
    {
        return (string) WithdrawalRequest::where('status', 'pending')->count() ?: null;
    }
}
