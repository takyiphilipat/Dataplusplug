<?php

namespace App\Filament\Resources\Agents\Tables;

use App\Models\Agent;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use App\Models\AgentGift;
use Filament\Actions\DeleteAction;

class AgentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(
                Agent::query()
                    ->withSum(['orders as total_orders_profit' => fn($q) => $q->where('payment_status', 'success')], 'agent_profit')
                    ->withSum('gifts as total_gifts', 'amount')
                    ->withSum(['withdrawalRequests as withdrawn_sum' => fn($q) => $q->where('status', 'approved')], 'amount')
                    ->withSum(['withdrawalRequests as pending_sum' => fn($q) => $q->where('status', 'pending')], 'amount')
            )
            ->columns([
                TextColumn::make('user.name')
                    ->label('Agent Name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Agent $record): string => $record->user->email)
                    ->copyable(),

                TextColumn::make('user.mobile')
                    ->label('Mobile')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('referral_code')
                    ->label('Referral Code')
                    ->searchable()
                    ->copyable()
                    ->weight('bold')
                    ->color('primary'),

                TextColumn::make('referral_url')
                    ->label('Referral URL')
                    ->state(fn (Agent $record): string => url($record->referral_code))
                    ->copyable()
                    ->limit(40)
                    ->tooltip(fn (Agent $record): string => url($record->referral_code)),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                TextColumn::make('total_orders')
                    ->label('Total Orders')
                    ->state(fn (Agent $record): int =>
                        $record->orders()->where('payment_status', 'success')->count()
                    )
                    ->badge()
                    ->color('info'),

                TextColumn::make('total_earnings')
                    ->label('Total Earnings')
                    ->state(fn (Agent $record): float =>
                        ($record->total_orders_profit ?? 0) + ($record->total_gifts ?? 0)
                    )
                    ->money('GHS')
                    ->color('success')
                    ->weight('bold'),

                TextColumn::make('current_balance')
                    ->label('Current Balance')
                    ->state(fn (Agent $record): float =>
                        max(0, (($record->total_orders_profit ?? 0) + ($record->total_gifts ?? 0)) - (($record->withdrawn_sum ?? 0) + ($record->pending_sum ?? 0)))
                    )
                    ->money('GHS')
                    ->color('primary')
                    ->weight('bold'),

                TextColumn::make('withdrawn_sum')
                    ->label('Withdrawn')
                    ->state(fn (Agent $record) => $record->withdrawn_sum ?? 0)
                    ->color('success')
                    ->money('GHS'),

                TextColumn::make('pending_sum')
                    ->label('Pending')
                    ->state(fn (Agent $record) => $record->pending_sum ?? 0)
                    ->color('warning')
                    ->money('GHS'),

                TextColumn::make('created_at')
                    ->label('Joined')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('gift')
                    ->label('Gift')
                    ->icon('heroicon-o-gift')
                    ->color('success')
                    ->form([
                        TextInput::make('amount')
                            ->numeric()
                            ->required()
                            ->minValue(1),
                        Textarea::make('note')
                            ->placeholder('Reason for gift (optional)'),
                    ])
                    ->action(function (array $data, Agent $record) {
                        $gift = AgentGift::create([
                            'agent_id' => $record->id,
                            'amount' => $data['amount'],
                            'note' => $data['note'] ?? null,
                        ]);

                        // Notify agent
                        $record->user->notify(new \App\Notifications\GiftReceivedNotification($gift->amount));
                    })
                    ->successNotificationTitle('Gift sent successfully 🎁'),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->label('Delete')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}



