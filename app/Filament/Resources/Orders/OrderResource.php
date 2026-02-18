<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Filament\Resources\Orders\Schemas\OrderInfolist;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    // Sidebar order
    protected static ?int $navigationSort = 3;

    // Sidebar icon
    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShoppingCart;

    // Optional: change sidebar label
    protected static ?string $navigationLabel = 'Orders';

    protected static ?string $modelLabel = 'Order';
    protected static ?string $pluralModelLabel = 'Orders';

    /*
    |--------------------------------------------------------------------------
    | Navigation Badge (Order Counter)
    |--------------------------------------------------------------------------
    */

    // Show total number of orders in sidebar
    public static function getNavigationBadge(): ?string
    {
        return (string) Order::count();
    }

    // Badge color
    public static function getNavigationBadgeColor(): ?string
    {

                return Order::whereDate('created_at', today())
                ->where('payment_status', 'pending')
                ->exists()
                ? 'danger'
                : 'success';
    }

    /*
    |--------------------------------------------------------------------------
    | Resource Configuration
    |--------------------------------------------------------------------------
    */

    public static function form(Schema $schema): Schema
    {
        return OrderForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrderInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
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
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
