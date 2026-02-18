<?php

use Livewire\Component;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;

new class extends Component
{
    public string $query = '';

    public array $results = [];

    public function updatedQuery()
    {
        if (strlen($this->query) < 2) {
            $this->results = [];
            return;
        }

        $this->results = [
            'orders' => Order::where('order_number', 'like', "%{$this->query}%")
                ->orWhere('beneficiary_number', 'like', "%{$this->query}%")
                ->limit(5)
                ->get(),

            'products' => Product::where('name', 'like', "%{$this->query}%")
                ->limit(5)
                ->get(),

            'categories' => Category::where('name', 'like', "%{$this->query}%")
                ->limit(5)
                ->get(),
        ];
    }
};
?>

<div class="relative w-80">
    <input
        type="text"
        wire:model.debounce.400ms="query"
        placeholder="Search orders, products, networks..."
        class="w-full rounded-md border-gray-300 shadow-sm focus:ring-1 focus:ring-primary focus:border-primary"
    />

    @if(!empty($results))
        <div class="absolute mt-1 w-full bg-white dark:bg-gray-800 border rounded-md shadow-lg max-h-64 overflow-y-auto z-50">

            @if(count($results['orders']))
                <div class="px-3 py-1 text-xs font-bold text-gray-500">Orders</div>
                @foreach($results['orders'] as $order)
                    <a href="{{ route('filament.admin.resources.orders.edit', $order) }}"
                       class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                        #{{ $order->order_number }}
                    </a>
                @endforeach
            @endif

            @if(count($results['products']))
                <div class="px-3 py-1 text-xs font-bold text-gray-500">Products</div>
                @foreach($results['products'] as $product)
                    <a href="{{ route('filament.admin.resources.products.edit', $product) }}"
                       class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                        {{ $product->name }}
                    </a>
                @endforeach
            @endif

            @if(count($results['categories']))
                <div class="px-3 py-1 text-xs font-bold text-gray-500">Networks</div>
                @foreach($results['categories'] as $category)
                    <a href="{{ route('filament.admin.resources.categories.edit', $category) }}"
                       class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                        {{ $category->name }}
                    </a>
                @endforeach
            @endif

        </div>
    @endif
</div>
