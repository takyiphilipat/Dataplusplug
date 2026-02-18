<?php

namespace App\Filament\Resources\Agents\Tables;

use App\Models\Agent;  // ← Add this line!
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AgentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Agent Name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Agent $record): string => $record->user->email),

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
                        $record->orders()->where('payment_status', 'success')->sum('agent_profit')
                    )
                    ->money('GHS')
                    ->color('success')
                    ->weight('bold'),

                TextColumn::make('created_at')
                    ->label('Joined')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
