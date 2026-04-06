<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class AgentOrders extends BaseWidget
{
    protected static bool $isDiscovered = false;
    public ?\App\Models\Agent $record = null; // this is IMPORTANT

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
{
    return $table
        ->query(
            Order::query()
                ->when(
                    $this->record,
                    fn ($query) => $query->where('agent_id', $this->record->id),
                    fn ($query) => $query->whereRaw('1 = 0')
                )
                ->latest()
        )
        ->columns([
            Tables\Columns\TextColumn::make('order_number')
                ->label('Order #')
                ->searchable(),

            Tables\Columns\TextColumn::make('beneficiary_number')
                ->label('Customer'),

            Tables\Columns\TextColumn::make('price')
                ->money('GHS'),

            Tables\Columns\TextColumn::make('agent_profit')
                ->label('Profit')
                ->money('GHS'),

            Tables\Columns\BadgeColumn::make('payment_status')
                ->colors([
                    'success' => 'success',
                    'pending' => 'warning',
                    'failed' => 'danger',
                ]),

            Tables\Columns\BadgeColumn::make('delivery_status')
                ->colors([
                    'delivered' => 'success',
                    'pending' => 'warning',
                    'failed' => 'danger',
                ]),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime(),
        ])
        ->defaultPaginationPageOption(10);
}
}
