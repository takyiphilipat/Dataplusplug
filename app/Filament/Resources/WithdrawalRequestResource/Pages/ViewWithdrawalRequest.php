<?php

namespace App\Filament\Resources\WithdrawalRequestResource\Pages;

use App\Filament\Resources\WithdrawalRequestResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\TextEntry;
use Filament\Schemas\Components\Grid;


class ViewWithdrawalRequest extends ViewRecord
{
    protected static string $resource = WithdrawalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn () => $this->record->status === 'pending')
                ->requiresConfirmation()
                ->modalHeading('Approve Withdrawal')
                ->modalDescription(fn () =>
                    'Approve GHS ' . number_format($this->record->amount, 2) .
                    ' for ' . $this->record->agent->user->name .
                    ' → MoMo: ' . $this->record->mobile_number
                )
                ->form([
                    \Filament\Forms\Components\Textarea::make('notes')
                        ->label('Notes (Optional)')
                        ->placeholder('Any notes for the agent...')
                        ->rows(3),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'status' => 'approved',
                        'notes' => $data['notes'] ?? null,
                        'processed_at' => now(),
                    ]);

                    Notification::make()
                        ->title('✅ Withdrawal Approved!')
                        ->body('Your withdrawal of GHS ' . number_format($this->record->amount, 2) . ' has been approved!')
                        ->success()
                        ->sendToDatabase($this->record->agent->user);

                    Notification::make()
                        ->title('Approved!')
                        ->body('GHS ' . number_format($this->record->amount, 2) . ' approved')
                        ->success()
                        ->send();

                    return redirect()->route('filament.admin.resources.withdrawal-requests.index');
                }),

            Actions\Action::make('reject')
                ->label('Reject')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn () => $this->record->status === 'pending')
                ->requiresConfirmation()
                ->modalHeading('Reject Withdrawal')
                ->modalDescription(fn () =>
                    'Reject GHS ' . number_format($this->record->amount, 2) .
                    ' for ' . $this->record->agent->user->name . '?'
                )
                ->form([
                    \Filament\Forms\Components\Textarea::make('notes')
                        ->label('Reason for Rejection')
                        ->placeholder('Why are you rejecting this withdrawal?')
                        ->required()
                        ->rows(3),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'status' => 'rejected',
                        'notes' => $data['notes'],
                        'processed_at' => now(),
                    ]);

                    Notification::make()
                        ->title('❌ Withdrawal Rejected')
                        ->body('Your withdrawal was rejected. Reason: ' . $data['notes'])
                        ->danger()
                        ->sendToDatabase($this->record->agent->user);

                    Notification::make()
                        ->title('Rejected')
                        ->body('GHS ' . number_format($this->record->amount, 2) . ' rejected')
                        ->danger()
                        ->send();

                    return redirect()->route('filament.admin.resources.withdrawal-requests.index');
                }),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Withdrawal Details')
                ->schema([
                    Grid::make(2)
                        ->schema([
                            TextEntry::make('agent.user.name')
                                ->label('Agent Name'),

                            TextEntry::make('agent.user.mobile')
                                ->label('Agent Phone')
                                ->copyable(),

                            TextEntry::make('mobile_number')
                                ->label('Payment MoMo Number')
                                ->copyable()
                                ->icon('heroicon-o-phone')
                                ->color('primary'),

                            TextEntry::make('amount')
                                ->label('Amount')
                                ->money('GHS')
                                ->color('success')
                                ->weight('bold'),

                            TextEntry::make('status')
                                ->badge()
                                ->color(fn (string $state): string => match($state) {
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    default => 'gray',
                                }),

                            TextEntry::make('requested_at')
                                ->label('Requested At')
                                ->dateTime('d M Y, h:i A'),

                            TextEntry::make('processed_at')
                                ->label('Processed At')
                                ->dateTime('d M Y, h:i A')
                                ->placeholder('Not processed yet'),

                            TextEntry::make('notes')
                                ->label('Notes')
                                ->placeholder('No notes')
                                ->columnSpanFull(),
                        ]),
                ]),
        ]);
    }
}
