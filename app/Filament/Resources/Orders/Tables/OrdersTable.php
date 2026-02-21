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
use Filament\Tables\Columns\SelectColumn;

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
                TextColumn::make('agent.referral_code')
                    ->label('Agent')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('price')
                    ->money('GHS')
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

                SelectColumn::make('delivery_status')
                    ->label('Delivery Status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'delivered' => 'Delivered',
                        'failed' => 'Failed',
                    ])
                    ->sortable()
                    ->searchable()
                    ->afterStateUpdated(function ($record, $state) {
                        if ($state === 'delivered') {
                            $record->delivered_at = now();
                        } else {
                            $record->delivered_at = null;
                        }
                        $record->save();
                    }),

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
