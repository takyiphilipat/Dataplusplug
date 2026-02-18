<div>
    @if($show)
        <div class="fixed inset-0 z-[999] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="close"></div>

            <div class="relative z-10 w-full max-w-md bg-white dark:bg-gray-900 rounded-2xl shadow-2xl">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-white">Request Withdrawal</h2>
                            <p class="text-green-100 text-sm">Available: GHS {{ number_format($totalEarnings, 2) }}</p>
                        </div>
                        <button wire:click="close" class="text-white/70 hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Mobile Money Number *</label>
                        <input type="tel" wire:model="mobile" placeholder="0241234567" maxlength="10"
                            class="w-full px-4 py-3 border-2 rounded-xl focus:border-green-500 focus:ring-0" />
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Amount (GHS) *</label>
                        <input type="number" wire:model="amount" placeholder="0.00" step="0.01"
                            class="w-full px-4 py-3 border-2 rounded-xl focus:border-green-500 focus:ring-0" />
                        <div class="mt-1 flex justify-between text-xs">
                            <span>Max: GHS {{ number_format($totalEarnings, 2) }}</span>
                            <button wire:click="withdrawAll" class="text-green-600 font-semibold underline">Withdraw All</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Notes (Optional)</label>
                        <textarea wire:model="note" rows="2" placeholder="Any additional information..."
                            class="w-full px-4 py-3 border-2 rounded-xl focus:border-green-500 focus:ring-0 resize-none"></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 flex gap-3">
                    <button wire:click="close" class="flex-1 px-4 py-3 border-2 rounded-xl font-semibold">Cancel</button>
                    <button wire:click="submit" wire:loading.attr="disabled"
                        class="flex-1 px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl">
                        <span wire:loading.remove>Submit Request</span>
                        <span wire:loading>Processing...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
