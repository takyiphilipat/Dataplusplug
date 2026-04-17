<div class="space-y-4 p-2">

    <div class="grid grid-cols-2 gap-4">

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Full Name</p>
            <p class="font-semibold text-gray-900 dark:text-white">{{ $afa->name }}</p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Phone Number</p>
            <p class="font-semibold text-gray-900 dark:text-white">{{ $afa->phone_number }}</p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Date of Birth</p>
            <p class="font-semibold text-gray-900 dark:text-white">
                {{ $afa->date_of_birth?->format('d M Y') ?? '—' }}
            </p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Location</p>
            <p class="font-semibold text-gray-900 dark:text-white">{{ $afa->location }}</p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 col-span-2">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Ghana Card Number</p>
            <p class="font-semibold text-gray-900 dark:text-white font-mono">{{ $afa->ghana_card_number }}</p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Amount Paid</p>
            <p class="font-semibold text-green-600">GHS {{ number_format($afa->amount, 2) }}</p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Paystack Reference</p>
            <p class="font-semibold text-gray-900 dark:text-white font-mono text-sm">{{ $afa->paystack_reference ?? '—' }}</p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Payment Status</p>
            <span @class([
                'px-3 py-1 rounded-full text-xs font-bold uppercase',
                'bg-green-100 text-green-700'  => $afa->payment_status === 'paid',
                'bg-yellow-100 text-yellow-700' => $afa->payment_status === 'pending',
                'bg-red-100 text-red-700'       => $afa->payment_status === 'failed',
            ])>
                {{ ucfirst($afa->payment_status) }}
            </span>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Registration Status</p>
            <span @class([
                'px-3 py-1 rounded-full text-xs font-bold uppercase',
                'bg-green-100 text-green-700'  => $afa->registration_status === 'completed',
                'bg-yellow-100 text-yellow-700' => $afa->registration_status === 'pending',
                'bg-red-100 text-red-700'       => $afa->registration_status === 'failed',
            ])>
                {{ ucfirst($afa->registration_status) }}
            </span>
        </div>

        @if($afa->referral_code)
        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 col-span-2">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Referral Code</p>
            <p class="font-semibold text-gray-900 dark:text-white">{{ $afa->referral_code }}</p>
        </div>
        @endif

        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 col-span-2">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Registered At</p>
            <p class="font-semibold text-gray-900 dark:text-white">
                {{ $afa->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

    </div>

</div>
