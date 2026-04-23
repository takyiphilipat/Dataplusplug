<x-filament-panels::page>

    {{-- Base Price Control --}}
    <div class="mb-6 p-5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
        <div class="flex items-center gap-2 mb-4">
            <i class="fas fa-tag" style="color:#3b82f6;"></i>
            <h3 class="font-bold text-gray-800 dark:text-gray-100">Base AFA Registration Price</h3>
            <span class="text-xs text-gray-400 ml-2">— agents set prices above this</span>
        </div>
        <form wire:submit="savePrice">
            {{ $this->priceForm }}
            <div class="mt-4">
                <x-filament::button type="submit" size="sm">
                    <i class="fas fa-save me-1"></i> Update Base Price
                </x-filament::button>
            </div>
        </form>
    </div>

    {{-- Registrations Table --}}
    {{ $this->table }}

</x-filament-panels::page>
