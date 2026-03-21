<x-filament-panels::page>
<div class="space-y-6" id="provider-balance-page">

<!-- Load Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
    /* Scoped icon colors */
    #provider-balance-page .icon-green  { color: rgb(34, 197, 94); }
    #provider-balance-page .icon-red    { color: rgb(239, 68, 68); }
    #provider-balance-page .icon-yellow { color: rgb(234, 179, 8); }
    #provider-balance-page .icon-blue   { color: rgb(59, 130, 246); }
    #provider-balance-page .icon-gray   { color: rgb(107, 114, 128); }

    /* Normalize Bootstrap icon sizing */
    #provider-balance-page i.bi {
        font-size: 1rem;
        vertical-align: middle;
    }

    /* Dashboard card */
    #provider-balance-page .dashboard-card {
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 0.5rem;
        padding: 1rem 1.25rem;
        background-color: #fff;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }
    #provider-balance-page .dashboard-card:hover {
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        transform: translateY(-1px);
    }
    .dark #provider-balance-page .dashboard-card {
        background-color: #1f2937;
        border-color: rgba(255,255,255,0.1);
    }

    /* Headings & descriptions */
    #provider-balance-page .card-heading {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    #provider-balance-page .card-description {
        font-size: 0.7rem;
        color: #6b7280;
    }
    .dark #provider-balance-page .card-description { color: #9ca3af; }

    /* Balance typography */
    #provider-balance-page .balance-text {
        font-size: 2.25rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1;
    }

    /* Stat labels & values */
    #provider-balance-page .stat-label {
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #6b7280;
        letter-spacing: 0.05em;
    }
    .dark #provider-balance-page .stat-label { color: #9ca3af; }
    #provider-balance-page .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
    }

    /* Transactions ledger */
    #provider-balance-page .transaction-row {
        transition: background-color 0.2s ease;
    }
    #provider-balance-page .transaction-row:nth-child(even) {
        background-color: #fafafa;
    }
    .dark #provider-balance-page .transaction-row:nth-child(even) {
        background-color: rgba(255,255,255,0.05);
    }
    #provider-balance-page .transaction-row:hover {
        background-color: #f3f4f6;
    }
    .dark #provider-balance-page .transaction-row:hover {
        background-color: rgba(255,255,255,0.1);
    }
</style>

{{-- 💳 Wallet --}}
<x-filament::section class="dashboard-card">
    <x-slot name="heading">
        <div class="card-heading icon-green">
            <i class="bi bi-wifi"></i>
            <span>Nagonu Wallet</span>
        </div>
    </x-slot>
    <x-slot name="description">
        <span class="card-description">Auto-synced from Nagonu API</span>
    </x-slot>

    <p class="balance-text text-gray-900 dark:text-white mt-2">
        GH₵ {{ number_format($nagouBalance, 2) }}
    </p>
</x-filament::section>

{{-- 📊 Stats --}}
<x-filament::section class="dashboard-card">
    <x-slot name="heading">
        <div class="card-heading icon-blue">
            <i class="bi bi-bar-chart"></i>
            <span>Today's Summary</span>
        </div>
    </x-slot>
    <x-slot name="description">
        <span class="card-description">Orders processed today</span>
    </x-slot>

    <div class="grid grid-cols-2 gap-4 mt-2">
        <div>
            <p class="stat-label">Orders</p>
            <p class="stat-value text-gray-900 dark:text-white mt-1">
                {{ \App\Models\ProviderTransaction::where('type','deduction')->whereDate('created_at',today())->count() }}
            </p>
        </div>
        <div>
            <p class="stat-label">Deducted</p>
            <p class="stat-value text-primary-600 dark:text-primary-400 mt-1">
                GH₵ {{ number_format(\App\Models\ProviderTransaction::where('type','deduction')->whereDate('created_at',today())->sum('amount'), 2) }}
            </p>
        </div>
    </div>
</x-filament::section>

{{-- 📑 Transactions --}}
<x-filament::section class="dashboard-card">
    <x-slot name="heading">
        <div class="card-heading icon-gray">
            <i class="bi bi-clipboard"></i>
            <span>Recent Transactions</span>
        </div>
    </x-slot>
    <x-slot name="description">
        <span class="card-description">Last 10 balance movements</span>
    </x-slot>

    <div class="divide-y divide-gray-100 dark:divide-gray-700 -mx-6 -mb-6">
        @forelse(\App\Models\ProviderTransaction::latest()->take(10)->get() as $tx)
            <div class="transaction-row px-6 py-4 flex items-center justify-between">
                {{-- Transaction details --}}
            </div>
        @empty
            <div class="px-6 py-12 text-center">
                <i class="bi bi-clipboard-x icon-lg text-gray-300 dark:text-gray-600 mb-3"></i>
                <p class="text-sm text-gray-400">No transactions yet</p>
            </div>
        @endforelse
    </div>
</x-filament::section>

</div>
</x-filament-panels::page>
