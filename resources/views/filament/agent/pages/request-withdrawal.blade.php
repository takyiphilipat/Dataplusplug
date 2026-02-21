@php
    $agentId = auth()->user()->agent->id;
    $history = \App\Models\WithdrawalRequest::where('agent_id', $agentId)
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    $totalPaid = \App\Models\WithdrawalRequest::where('agent_id', $agentId)
        ->where('status', 'approved')
        ->sum('amount');
@endphp

<x-filament-panels::page>
    <div class="space-y-6" id="request-withdrawal-page">
        <style>
            #request-withdrawal-page svg { width: 1rem !important; height: 1rem !important; vertical-align: middle; }
            #request-withdrawal-page .stats-icon svg { width: 1.5rem !important; height: 1.5rem !important; }
            #request-withdrawal-page .card {
                background: white; padding: 1.25rem; border-radius: 0.75rem; border: 1px solid #e5e7eb; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            }
            @media (prefers-color-scheme: dark) {
                #request-withdrawal-page .card { background: #1f2937; color: #f9fafb; border: 1px solid #374151; }
            }
            #request-withdrawal-page .notice-banner { background: #fffbeb; border-left: 4px solid #f59e0b; color: #92400e; }
            @media (prefers-color-scheme: dark) {
                #request-withdrawal-page .notice-banner { background: rgba(146, 64, 14, 0.1); color: #fbbf24; }
            }
        </style>

        <div class="notice-banner p-4 rounded-r-xl shadow-sm">
            <div class="flex items-center gap-3">
                <x-heroicon-s-information-circle class="w-5 h-5" />
                <div>
                    <p class="text-sm font-bold">Withdrawal Processing Schedule</p>
                    <p class="text-xs opacity-90">Processed every <span class="font-bold underline">Friday</span>.</p>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
             <div class="card flex flex-col items-center text-center">
                <div class="stats-icon mb-2 p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-full">
                    <x-heroicon-s-wallet class="text-emerald-600 dark:text-emerald-400" />
                </div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Available</p>
                <p class="text-2xl font-bold mt-1 text-emerald-600">GHS {{ number_format($availableToWithdraw, 2) }}</p>
            </div>
            </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-s-banknotes class="w-4 h-4 text-gray-500" />
                            <span class="text-sm font-medium">Request Payout</span>
                        </div>
                    </x-slot>

                    <form wire:submit="submit" class="space-y-6">
                        {{ $this->form }}

                        <x-filament::button type="submit" size="lg" class="w-full shadow-md" icon="heroicon-s-paper-airplane">
                            Confirm & Submit
                        </x-filament::button>
                    </form>
                </x-filament::section>
            </div>

            <div class="lg:col-span-1">
                <x-filament::section heading="Recent Activity">
                    <div class="space-y-3 mt-2">
                        @forelse($history as $item)
                            <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                                <div>
                                    <p class="text-sm font-bold">GHS {{ number_format($item->amount, 2) }}</p>
                                    <p class="text-[10px] text-gray-400">To: {{ $item->mobile_number }}</p>
                                </div>
                                <x-filament::badge size="sm" :color="match($item->status) { 'pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', default => 'gray' }">
                                    {{ ucfirst($item->status) }}
                                </x-filament::badge>
                            </div>
                        @empty
                            <p class="text-xs text-center text-gray-500 py-4">No history.</p>
                        @endforelse
                    </div>
                </x-filament::section>
            </div>
        </div>
    </div>
</x-filament-panels::page>
