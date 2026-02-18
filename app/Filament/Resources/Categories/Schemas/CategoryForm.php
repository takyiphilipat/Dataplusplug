<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Network')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $set('slug', Str::slug($state));
                        }
                    }),

                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated()
                    ->helperText('Auto-generated from category name'),



                FileUpload::make('image')
            ->label('Category Image')
            ->image()
            ->directory('assets/images/categories')
            ->disk('public_direct')
            ->imagePreviewHeight('150')
            ->maxSize(204800)
            ->acceptedFileTypes([
                'image/jpeg',
                'image/png',
                'image/jpg',
                'image/gif',
                'image/webp',
            ])
            ->imageEditor()
            ->required()

            // ✅ THIS enables preview on EDIT
            ->afterStateHydrated(function ($state, callable $set) {
                if ($state && ! str_starts_with($state, 'assets/')) {
                    $set('image', 'assets/images/categories/' . $state);
                }
            })

            // ✅ Save ONLY filename back to DB
            ->saveUploadedFileUsing(function ($file) {
                $filename = now()->timestamp . '_' . $file->getClientOriginalName();
                $file->storeAs('assets/images/categories', $filename, 'public_direct');
                return $filename;
            })

            ->helperText('Upload an image (max 248MB). Supported formats: JPG, PNG, GIF, WebP'),
            ]);
    }
}
