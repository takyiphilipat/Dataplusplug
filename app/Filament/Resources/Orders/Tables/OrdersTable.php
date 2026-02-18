<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ExportAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Exports\OrderExporter;
use Filament\Actions\DeleteAction;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Order::query()->latest())
            ->columns([
                TextColumn::make('order_number')
                    ->searchable(),
                TextColumn::make('beneficiary_number')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Network')
                    ->searchable(),
                TextColumn::make('product.name')
                   ->label('Package')
                    ->searchable(),

                TextColumn::make('price')
                    ->money()
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->searchable()
                     ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'success',
                        'danger' => 'failed',
                    ]),
                TextColumn::make('payment_reference')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),


       BadgeColumn::make('delivery_status')
    ->label('Delivery')
    ->colors([
        'warning' => 'pending',
        'info' => 'processing',
        'success' => 'delivered',
        'danger' => 'failed',
    ])
    ->icons([
        'heroicon-o-clock' => 'pending',
        'heroicon-o-arrow-path' => 'processing',
        'heroicon-o-check-circle' => 'delivered',
        'heroicon-o-x-circle' => 'failed',
    ])
    ->sortable(),

TextColumn::make('delivered_at')
    ->label('Delivered At')
    ->dateTime('d M Y, h:i A')
    ->sortable()
    ->placeholder('Not delivered')
    ->toggleable(),



            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->color('warning'),
                EditAction::make(),
                DeleteAction::make() ->color('danger') ->label('Delete'),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->exporter(OrderExporter::class)
                    ->label('Export')
                    ->color('primary'),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
                DeleteBulkAction::make()
                    ->color('danger')->label('Delete Selected'),
            ]);
    }
}
