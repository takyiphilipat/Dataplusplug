<?php

namespace App\Filament\Agent\Resources\Orders;

use App\Filament\Agent\Resources\Orders\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;


class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-s-shopping-bag';

    protected static ?string $navigationLabel = 'My Orders';

    protected static ?string $slug = 'orders';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        $agent = auth()->user()->agent;

        return parent::getEloquentQuery()
            ->where('agent_id', $agent?->id)
            ->where('payment_status', 'success')
            ->orderBy('created_at', 'desc');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            // Agents can't create or edit orders
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('Order #')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->icon('heroicon-o-hashtag'),

                Tables\Columns\TextColumn::make('beneficiary_number')
                    ->label('Customer Phone')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-phone'),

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
                ->copyable(),




                Tables\Columns\TextColumn::make('category.name')
                    ->label('Network')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->description(fn (Order $record): string =>
                        'Base: GHS ' . number_format($record->product->price, 2)
                    ),

                Tables\Columns\TextColumn::make('price')
                    ->label('Sale Price')
                    ->money('GHS', true)
                    ->sortable()
                    ->description(fn (Order $record): string =>
                        'Customer paid GHS ' . number_format($record->price, 2)
                    ),

                Tables\Columns\TextColumn::make('agent_profit')
                    ->label('Your Profit')
                    ->money('GHS', true)
                    ->color('success')
                    ->weight('bold')
                    ->sortable()
                    ->icon('heroicon-o-currency-dollar'),

                Tables\Columns\BadgeColumn::make('payment_status')
                    ->label('Status')
                    ->colors([
                        'success' => 'success',
                        'warning' => 'pending',
                        'danger' => 'failed',
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 'success',
                        'heroicon-o-clock' => 'pending',
                        'heroicon-o-x-circle' => 'failed',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->since()
                    ->description(fn (Order $record): string =>
                        $record->created_at->format('d M Y, h:i A')
                    ),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Filter by Network')
                    ->multiple()
                    ->preload(),

                Tables\Filters\Filter::make('today')
                    ->label('Today')
                    ->query(fn (Builder $query) => $query->whereDate('created_at', today())),

                Tables\Filters\Filter::make('this_week')
                    ->label('This Week')
                    ->query(fn (Builder $query) => $query->whereBetween('created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ])),

                Tables\Filters\Filter::make('this_month')
                    ->label('This Month')
                    ->query(fn (Builder $query) => $query
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                    ),

                Tables\Filters\Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('From Date'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Until Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s') // Auto-refresh every 30 seconds
            ->emptyStateHeading('No orders yet')
            ->emptyStateDescription('Orders made through your referral link will appear here')
            ->emptyStateIcon('heroicon-o-shopping-bag');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),

        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $agent = auth()->user()->agent;
        if (!$agent) return null;

        return (string) Order::where('agent_id', $agent->id)
            ->where('payment_status', 'success')
            ->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
