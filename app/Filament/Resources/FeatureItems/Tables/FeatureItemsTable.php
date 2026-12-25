<?php

namespace App\Filament\Resources\FeatureItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use App\Support\FaIcons;
class FeatureItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
      TextColumn::make('icon')->html()
    ->formatStateUsing(fn ($state) =>
        '<i class="' . e($state) . ' fa-xl" style="' . e(FaIcons::style($state)) . '"></i>'),
        TextColumn::make('title'),
        TextColumn::make('text')->limit(50),
        ToggleColumn::make('is_active')->label('Show'),
    ])
    ->reorderable('sort_order')
    ->defaultSort('sort_order')
        ->actions([
        EditAction::make(),
        DeleteAction::make(),
    ]);
    }
}
