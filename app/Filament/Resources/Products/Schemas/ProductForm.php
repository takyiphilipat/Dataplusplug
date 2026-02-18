<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Str;
use App\Models\Category;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Category Dropdown
                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        $category = Category::find($state);
                        $categoryName = $category?->name ?? '';
                        $productName = $get('name') ?? '';

                        if ($categoryName && $productName) {
                            $slug = Str::slug($categoryName . '-' . $productName);
                            $set('slug', $slug);
                        }
                    }),

                // Product Name
                TextInput::make('name')
                    ->label('Package Name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        $category = Category::find($get('category_id'));
                        $categoryName = $category?->name ?? '';

                        if ($categoryName && $state) {
                            $slug = Str::slug($categoryName . '-' . $state);
                            $set('slug', $slug);
                        }
                    }),

                // Auto-generated Slug
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated()
                    ->helperText('Auto-generated from category + product name'),

                // Price
                TextInput::make('price')
                    ->label('Price')
                    ->required()
                    ->numeric()
                    ->minValue(0.01)
                    ->maxValue(99999679.99)
                    ->prefix(' GH₵')
                    ->step(0.01)
                    ->placeholder('0.00'),
            ]);
    }
}
