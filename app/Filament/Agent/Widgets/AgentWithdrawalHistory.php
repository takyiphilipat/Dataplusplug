<?php

namespace App\Filament\Agent\Widgets;

use App\Models\WithdrawalRequest;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Filters\SelectFilter;

class AgentWithdrawalHistory extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Withdrawal History';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                WithdrawalRequest::where('agent_id', Auth::user()->agent?->id)
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable(), // Enabled sorting

                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('GHS')
                    ->sortable() // Enabled sorting
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('mobile_number')
                    ->label('Mobile Number')
                    ->searchable() // Enabled searching by number
                    ->description(fn ($record) => $record->notes), 

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->searchable() 
                    ->sortable() // Enabled sorting by status
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'pending' => 'heroicon-m-arrow-path',
                        'approved' => 'heroicon-m-check-circle',
                        'rejected' => 'heroicon-m-x-circle',
                        default => 'heroicon-m-question-mark-circle',
                    }),

                Tables\Columns\TextColumn::make('processed_at')
                    ->label('Paid On')
                    ->dateTime()
                    ->sortable() // Enabled sorting
                    ->placeholder('Waiting...'),
            ])
            ->filters([
                // Added Filter for Approved, Rejected, and Pending
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ]);
    }
}