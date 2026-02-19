<x-filament-panels::page>
    {{-- Compact top stats --}}
<div class="grid gap-1 mb-2 md:grid-cols-3">
    <x-filament::card class="p-1 rounded shadow bg-emerald-600 text-white">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-[8px] font-medium opacity-90">Available</div>
                <div class="text-sm font-semibold mt-0.5">GHS {{ number_format($totalEarnings, 2) }}</div>
                <div class="text-[8px] opacity-80">Ready</div>
            </div>
            <!-- Font Awesome icon -->
            <i class="fa-solid fa-wallet w-4 h-4 opacity-90"></i>
        </div>
    </x-filament::card>

    <x-filament::card class="p-1 rounded shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-[8px] font-medium text-gray-600">Pending</div>
                @if($pendingRequest)
                    <div class="text-sm font-semibold text-warning-600 mt-0.5">GHS {{ number_format($pendingRequest->amount,2) }}</div>
                    <div class="text-[8px] text-gray-500">Awaiting</div>
                @else
                    <div class="text-sm font-semibold text-gray-400 mt-0.5">—</div>
                    <div class="text-[8px] text-gray-500">None</div>
                @endif
            </div>
            <i class="fa-regular fa-clock w-4 h-4 {{ $pendingRequest ? 'text-warning-500' : 'text-gray-300' }}"></i>
        </div>
    </x-filament::card>

    <x-filament::card class="p-1 rounded shadow">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-[8px] font-medium text-gray-600">Withdrawn</div>
                <div class="text-sm font-semibold mt-0.5">
                    GHS {{ number_format(\App\Models\WithdrawalRequest::where('agent_id', auth()->user()->agent->id)->where('status','approved')->sum('amount'), 2) }}
                </div>
                <div class="text-[8px] text-gray-500">All time</div>
            </div>
            <i class="fa-solid fa-circle-check w-4 h-4 text-success-500"></i>
        </div>
    </x-filament::card>
</div>



 {{-- Withdrawal Form --}}
@if($totalEarnings <= 0)
    <div class="mb-6 p-6 bg-gray-50 dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">No Earnings Yet</h3>
        <p class="text-sm text-gray-500">Start referring customers to earn commissions!</p>
    </div>
@else
    @if($pendingRequest)
        <div class="mb-6 p-4 bg-warning-50 dark:bg-warning-900/20 border-l-4 border-warning-500 rounded-lg">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-clock text-warning-600 mt-1"></i>
                <div class="flex-1">
                    <h3 class="font-semibold text-warning-900 dark:text-warning-100 text-sm">Pending Request</h3>
                    <p class="text-xs text-warning-700 dark:text-warning-300 mt-1">
                        <span class="font-bold">GHS {{ number_format($pendingRequest->amount, 2) }}</span> to
                        <span class="font-mono">{{ $pendingRequest->mobile_number }}</span> •
                        {{ $pendingRequest->requested_at->diffForHumans() }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit="submit">
        {{ $this->form }}

        <div class="mt-6 flex gap-3">
            <x-filament::button
                type="submit"
                size="lg"
                class="flex-1"
                :disabled="$pendingRequest !== null"
                wire:loading.attr="disabled"
            >
                @if($pendingRequest)
                    <i class="fa-solid fa-lock mr-2"></i>
                    Pending Request - Please Wait
                @else
                    <span wire:loading.remove>
                        <i class="fa-solid fa-paper-plane mr-2"></i>
                        Submit Withdrawal Request
                    </span>
                    <span wire:loading>
                        <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                        Processing...
                    </span>
                @endif
            </x-filament::button>
        </div>

        @if($pendingRequest)
            <p class="text-xs text-center text-gray-500 mt-3">
                <i class="fa-solid fa-info-circle mr-1"></i>
                You can submit a new request once admin processes your pending withdrawal
            </p>
        @endif
    </form>
@endif

    {{-- Compact recent list --}}
    <div>
        <h3 class="text-sm font-semibold mb-2">Recent</h3>
        @php
            $recentRequests = \App\Models\WithdrawalRequest::where('agent_id', auth()->user()->agent->id)->orderBy('created_at','desc')->take(5)->get();
        @endphp

        <div class="space-y-2">
            @foreach($recentRequests as $request)
                <div class="flex items-center justify-between p-2 rounded-md bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 text-sm">
                    <div class="truncate">
                        <div class="font-medium">GHS {{ number_format($request->amount,2) }}</div>
                        <div class="text-xs text-gray-500 truncate">{{ $request->mobile_number }} • {{ $request->requested_at->format('M d') }}</div>
                    </div>

                    <x-filament::badge :color="match($request->status) { 'pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger' }" />
                </div>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
