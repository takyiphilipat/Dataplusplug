<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WithdrawalRequestResource\Pages;
use App\Models\WithdrawalRequest;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use BackedEnum;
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
        return $schema->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('agent.user.name')
                    ->label('Agent')
                    ->searchable()
                    ->sortable()
                    ->description(fn (WithdrawalRequest $record): string =>
                        $record->agent->user->mobile ?? ''
                    ),

                Tables\Columns\TextColumn::make('mobile_number')
                    ->label('MoMo Number')
                    ->copyable()
                    ->icon('heroicon-o-phone')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('GHS')
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('notes')
                    ->label('Notes')
                    ->placeholder('No notes')
                    ->limit(50)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('requested_at')
                    ->label('Requested')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->since(),

                Tables\Columns\TextColumn::make('processed_at')
                    ->label('Processed')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('Not yet')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([

                // Just remove actions for now - approve/reject from view page
            ])
            ->recordUrl(fn ($record) => route('filament.admin.resources.withdrawal-requests.view', ['record' => $record]))
            ->bulkActions([])
            ->defaultSort('requested_at', 'desc')
            ->poll('30s');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWithdrawalRequests::route('/'),
            'view' => Pages\ViewWithdrawalRequest::route('/{record}'),
        ];
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }

    public static function getNavigationBadge(): ?string
    {
        $count = WithdrawalRequest::where('status', 'pending')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
