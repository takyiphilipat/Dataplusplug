<?php

namespace App\Filament\Resources\FeatureItems;

use App\Filament\Resources\FeatureItems\Pages\CreateFeatureItem;
use App\Filament\Resources\FeatureItems\Pages\EditFeatureItem;
use App\Filament\Resources\FeatureItems\Pages\ListFeatureItems;
use App\Filament\Resources\FeatureItems\Schemas\FeatureItemForm;
use App\Filament\Resources\FeatureItems\Tables\FeatureItemsTable;
use App\Models\FeatureItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FeatureItemResource extends Resource
{
    protected static ?string $model = FeatureItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;
    protected static ?string $navigationLabel = 'Anouncement';

    public static function form(Schema $schema): Schema
    {
        return FeatureItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeatureItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeatureItems::route('/'),
            'create' => CreateFeatureItem::route('/create'),
            'edit' => EditFeatureItem::route('/{record}/edit'),
        ];
    }
}
