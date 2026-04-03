<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Filament\Exports\OrderExporter;
use App\Models\Order;
use App\Services\NagonuService;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Action;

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
                        'danger'  => 'failed',
                    ]),
                TextColumn::make('payment_channel')
                ->label('Channel')
                ->badge()
                ->color(fn ($state) => match($state) {
                    'mobile_money' => 'success',
                    'card'         => 'info',
                    default        => 'gray',
                }),


                TextColumn::make('receipt_number')
                    ->label('Receipt')
                     ->searchable()
                    ->copyable(),


                TextColumn::make('paid_at')
                    ->label('Paid At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                TextColumn::make('payment_reference')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('nagonu_reference_id')
                    ->label('Nagonu Ref')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // ✅ Admin can still override manually — default comes from Nagonu
                SelectColumn::make('delivery_status')
                    ->label('Delivery Status')
                    ->options([
                        'pending'    => 'Pending',
                        'processing' => 'Processing',
                        'delivered'  => 'Delivered',
                        'failed'     => 'Failed',
                    ])
                    ->sortable()
                    ->afterStateUpdated(function ($record, $state) {
                        if ($state === 'delivered') {
                            $record->delivered_at = now();
                        } else {
                            $record->delivered_at = null;
                        }
                        $record->save();
                    }),

                // ✅ delivered_at comes from Nagonu's order_date + order_time
                TextColumn::make('delivered_at')
                    ->label('Delivered At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->placeholder('Not delivered')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make()->color('warning'),

                // ✅ NEW — Sync status from Nagonu per order
                Action::make('sync_status')
                    ->label('Sync Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->visible(fn ($record) =>
                        $record->payment_status === 'success' &&
                        !empty($record->nagonu_reference_id) &&
                        $record->delivery_status !== 'delivered'
                    )
                    ->action(function ($record) {
                        $record->loadMissing('product');
                        $status = app(NagonuService::class)->syncOrderStatus($record);

                        Notification::make()
                            ->title('Status Synced')
                            ->body("Order #{$record->order_number} → {$status}")
                            ->success()
                            ->send();
                    }),

                EditAction::make(),
                DeleteAction::make()->color('danger')->label('Delete'),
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
