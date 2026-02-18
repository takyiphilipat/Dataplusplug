<x-filament::page>
    {{-- Mount the modal --}}
    <livewire:agent.withdrawal-modal />

    {{-- Render widgets --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($widgets as $widget)
            <livewire:filament-widget :name="$widget" />
        @endforeach
    </div>
</x-filament::page>
