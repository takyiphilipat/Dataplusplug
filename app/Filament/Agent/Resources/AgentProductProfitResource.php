<?php

namespace App\Filament\Agent\Resources;

use App\Filament\Agent\Resources\AgentProductProfitResource\Pages;
use App\Models\AgentProductProfit;
use App\Models\Product;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;



class AgentProductProfitResource extends Resource
{
    protected static ?string $model = AgentProductProfit::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationLabel = 'My Profit Margins';

    protected static ?string $modelLabel = 'Profit Margin';

    protected static ?int $navigationSort = 99;

    public static function getEloquentQuery(): Builder
    {
        $agent = auth()->user()->agent;
        return parent::getEloquentQuery()->where('agent_id', $agent?->id);
    }

    public static function form(Schema $schema): Schema
    {
        $agent = auth()->user()->agent;

        return $schema->schema([
            Forms\Components\Hidden::make('agent_id')
                ->default($agent?->id)
                ->required(),

            Forms\Components\Select::make('product_id')
                ->label('Select Product')
                ->options(function () use ($agent) {
                    $existingProductIds = AgentProductProfit::where('agent_id', $agent?->id)
                        ->pluck('product_id')
                        ->toArray();

                    return Product::with('category')
                        ->whereNotIn('id', $existingProductIds)
                        ->get()
                        ->mapWithKeys(function ($product) {
                            return [
                                $product->id => $product->category->name . ' - ' . $product->name . ' (GHS ' . number_format($product->price, 2) . ')'
                            ];
                        });
                })
                ->searchable()
                ->required()
                ->disabled(fn ($record) => $record !== null),

            Forms\Components\TextInput::make('profit_amount')
                ->label('Your Profit Amount (GHS)')
                ->required()
                ->numeric()
                ->prefix('GHS')
                ->minValue(0)
                ->step(0.01),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.category.name')
                    ->label('Network')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('product.price')
                    ->label('Base Price')
                    ->money('GHS')
                    ->sortable(),

                Tables\Columns\TextInputColumn::make('profit_amount')
                    ->label('Your Profit ↕️')
                    ->rules(['required', 'numeric', 'min:0'])
                    ->sortable()
                    ->afterStateUpdated(function ($state, $record) {
                        $record->profit_amount = floatval($state);
                        $record->save();

                        Notification::make()
                            ->title('Profit Updated!')
                            ->body('Set to GHS ' . number_format($state, 2))
                            ->success()
                            ->send();
                    }),

                Tables\Columns\TextColumn::make('final_price')
                    ->label('Customer Pays')
                    ->state(function (AgentProductProfit $record) {
                        return $record->product->price + $record->profit_amount;
                    })
                    ->money('GHS')
                    ->color('primary')
                    ->weight('bold')
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make()->color('warning'),
                EditAction::make(),
                DeleteAction::make() ->color('danger') ->label('Delete'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAgentProductProfits::route('/'),
            'create' => Pages\CreateAgentProductProfit::route('/create'),
            'edit' => Pages\EditAgentProductProfit::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $agent = auth()->user()->agent;
        if (!$agent) return null;
        return (string) AgentProductProfit::where('agent_id', $agent->id)->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
