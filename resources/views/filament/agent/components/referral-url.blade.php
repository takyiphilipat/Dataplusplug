<div class="space-y-2">
    <div class="flex items-center gap-2">
        <input
            type="text"
            readonly
            value="{{ url($getRecord()->referral_code) }}"
            class="flex-1 text-sm font-mono bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:outline-none"
        >
        <button
            type="button"
            onclick="copyReferralUrl('{{ url($getRecord()->referral_code) }}')"
            class="inline-flex items-center gap-1 px-3 py-2 text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 rounded-lg transition-colors"
        >
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
            </svg>
            Copy
        </button>
    </div>
    <p class="text-xs text-gray-500 dark:text-gray-400">
        <svg class="w-4 h-4 inline mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
        </svg>
        Share this link with customers to earn commission on their purchases
    </p>
</div>

<script>
    function copyReferralUrl(url) {
        navigator.clipboard.writeText(url).then(function() {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    message: 'Referral URL copied to clipboard!',
                    type: 'success'
                }
            }));
        }).catch(function(err) {
            console.error('Could not copy text: ', err);
        });
    }
</script>
