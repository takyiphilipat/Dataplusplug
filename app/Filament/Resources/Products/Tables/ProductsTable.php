<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use App\Models\Category;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category.name')
                    ->label('Network')
                    ->badge()
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Package')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('nagonu_service_name')
                    ->label('Service Name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('nagonu_network')
                    ->label('Network (Nagonu)')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('nagonu_offer_id')
                    ->label('Offer ID')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('nagonu_price')
                    ->label('Cost (GH₵)')
                    ->money('GHS')
                    ->sortable(),


                // ✅ Inline editable selling price
                TextInputColumn::make('price')
                    ->label('Sell Price (GH₵)')
                    ->prefix('GH₵')
                    ->rules(['required', 'numeric', 'min:0.01'])
                    ->updateStateUsing(function ($state, $record) {
                        $record->update(['price' => floatval($state)]);

                        Notification::make()
                            ->title('Price Updated!')
                            ->body("{$record->name} sell price set to GH₵ " . number_format($state, 2))
                            ->success()
                            ->send();

                        return floatval($state);
                    })
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                ToggleColumn::make('in_stock')
                    ->label('In Stock')
                    ->default(true),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Network')
                    ->options(Category::pluck('name', 'id')),

                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->color('danger'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('category_id');
    }
}
