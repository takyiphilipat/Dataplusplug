<?php

namespace App\Filament\Agent\Resources;

use App\Models\AgentProductProfit;
use App\Models\Product;
use App\Models\Category;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Notifications\Notification;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use BackedEnum;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ButtonAction;
use Laravel\Sail\SailServiceProvider;

class AgentProductProfitResource extends Resource
{
    protected static ?string $model = Product::class; // ✅ Switch to Product
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'My Profit Margins';
    protected static ?string $modelLabel = 'Profit Margin';
    protected static ?int $navigationSort = 99;

    public static function getEloquentQuery(): Builder
    {
        $agent = auth()->user()->agent;

        return Product::query()
        ->with('category')
        ->addSelect([
            'agent_profit' => AgentProductProfit::query()
                ->select('profit_amount')
                ->whereColumn('product_id', 'products.id')
                ->where('agent_id', $agent?->id)
                ->limit(1),
        ]);
          
    }

 public static function table(Table $table): Table
{
    $agent = auth()->user()->agent;

    return $table
        ->columns([
            Tables\Columns\TextColumn::make('category.name')
                ->label('Network')
                ->badge()
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('name')
                ->label('Product')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('price')
                ->label('Base Price')
                ->money('GHS')
                ->sortable(),

          Tables\Columns\TextInputColumn::make('agent_profit')
    ->label('Your Profit ↕️')
    ->prefix('GHS')
    ->rules(['nullable', 'numeric', 'min:0'])
    ->updateStateUsing(function ($state, $record) use ($agent) {
        // Manually persist profit in the pivot table
        $profit = AgentProductProfit::firstOrNew([
            'agent_id' => $agent->id,
            'product_id' => $record->id,
        ]);
        $profit->profit_amount = floatval($state);
        $profit->save();

        Notification::make()
            ->title('Profit Updated!')
            ->body('Set to GHS ' . number_format($state, 2))
            ->success()
            ->send();

        // Return the state so the UI shows the updated value
        return $profit->profit_amount;
    })
    ->sortable(),


            Tables\Columns\TextColumn::make('final_price')
                ->label('Customer Pays')
                ->state(function ($record) {
                    $basePrice = $record->price;
                    $agentProfit = $record->agent_profit ?? 0;
                    return $basePrice + $agentProfit;
                })
                ->money('GHS')
                ->color('primary')
                ->weight('bold')
                ->sortable(),
        ])

     

     ->groups([
    Tables\Grouping\Group::make('category.name')
        ->label('Category Name')
        ->collapsible(),
])

        ->defaultSort('products.created_at', 'asc');
}


    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Agent\Resources\AgentProductProfitResource\Pages\ListAgentProductProfits::route('/'),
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
