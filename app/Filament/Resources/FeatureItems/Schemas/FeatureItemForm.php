<?php

namespace App\Filament\Resources\FeatureItems\Schemas;

use App\Models\FeatureItem;
use App\Support\FaIcons;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FeatureItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('icon')
                ->options(FaIcons::options())
                ->allowHtml()
                ->searchable()
                ->getSearchResultsUsing(fn (string $search) => FaIcons::search($search))
                ->getOptionLabelUsing(fn ($value) => FaIcons::label($value))
                ->helperText('Type to search, e.g. "maintenance", "warning", "money".')
                ->required(),
            TextInput::make('title')->required()->maxLength(40),
            TextInput::make('text')->required()->maxLength(90),
            Toggle::make('is_active')->label('Show on site')->default(true),
            Hidden::make('sort_order')
                ->default(fn () => (FeatureItem::max('sort_order') ?? 0) + 1),
        ]);
    }
}
