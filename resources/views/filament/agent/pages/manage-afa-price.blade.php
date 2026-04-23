<x-filament-panels::page>

    {{-- Summary Cards --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.5rem;">
        <div style="background:linear-gradient(135deg,#eff6ff,#dbeafe); border:1.5px solid #bfdbfe;
                    border-radius:1rem; padding:1.1rem 1.3rem; text-align:center;">
            <div style="font-size:0.68rem; font-weight:700; text-transform:uppercase;
                        letter-spacing:0.1em; color:#1d4ed8; margin-bottom:0.4rem;">
                <i class="fas fa-users me-1"></i> Total Registered
            </div>
            <div style="font-size:2rem; font-weight:800; color:#1e40af;">
                {{ $this->totalCount }}
            </div>
        </div>

        <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7); border:1.5px solid #bbf7d0;
                    border-radius:1rem; padding:1.1rem 1.3rem; text-align:center;">
            <div style="font-size:0.68rem; font-weight:700; text-transform:uppercase;
                        letter-spacing:0.1em; color:#15803d; margin-bottom:0.4rem;">
                <i class="fas fa-coins me-1"></i> Total Collected
            </div>
            <div style="font-size:1.6rem; font-weight:800; color:#16a34a;">
                GHS {{ number_format($this->totalEarned, 2) }}
            </div>
        </div>

        <div style="background:linear-gradient(135deg,#fefce8,#fef9c3); border:1.5px solid #fde68a;
                    border-radius:1rem; padding:1.1rem 1.3rem; text-align:center;">
            <div style="font-size:0.68rem; font-weight:700; text-transform:uppercase;
                        letter-spacing:0.1em; color:#92400e; margin-bottom:0.4rem;">
                <i class="fas fa-hand-holding-usd me-1"></i> Your Profit
            </div>
            <div style="font-size:1.6rem; font-weight:800; color:#b45309;">
                GHS {{ number_format($this->totalProfit, 2) }}
            </div>
        </div>
    </div>

    {{-- Price Form --}}
    <form wire:submit="save">
        {{ $this->form }}
        <div class="mt-4 mb-6">
            <x-filament::button type="submit" size="lg">
                <i class="fas fa-save me-1"></i> Save Price
            </x-filament::button>
        </div>
    </form>

    {{-- Registrations Table --}}
    {{ $this->table }}

</x-filament-panels::page>
