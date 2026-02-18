<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section 1: Order Details
                ComponentsSection::make('Order Details')
                    ->schema([
                        TextEntry::make('order_number')
                            ->label('Order Number'),
                        TextEntry::make('beneficiary_number')
                            ->label('Beneficiary Number'),
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),

                // Section 2: Network & Product
                  ComponentsSection::make('Network & Product')
                    ->schema([
                        TextEntry::make('category.name')
                            ->label('Network'),
                        TextEntry::make('product.name')
                            ->label('Product'),
                        TextEntry::make('price')
                            ->label('Price')
                            ->money('GHS', true),
                    ]),

                // Section 3: Payment Information
                ComponentsSection::make('Payment Information')
                    ->schema([
                        TextEntry::make('payment_status')
                            ->label('Payment Status')
                            ->badge()
                            ->colors([
                                'warning' => 'pending',
                                'success' => 'success',
                                'danger' => 'failed',
                            ]),

                        TextEntry::make('payment_reference')
                            ->label('Payment Reference')
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
