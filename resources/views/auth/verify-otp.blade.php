<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Enter the 6-digit OTP sent to <strong>{{ session('otp_email') }}</strong>.
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm font-medium text-green-600">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.otp.verify') }}">
        @csrf
        <div>
            <x-input-label for="otp" :value="__('OTP Code')" />
            <x-text-input id="otp" name="otp" type="text" inputmode="numeric"
                maxlength="6" class="mt-1 block w-full tracking-widest text-center text-xl"
                required autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="mt-4 flex items-center justify-between">

            {{-- ✅ Practice 6 — Resend cooldown timer --}}
            <span id="resend-wrapper" class="text-sm">
                <a id="resend-link" href="{{ route('password.request') }}"
                   class="text-gray-400 pointer-events-none">
                    Resend OTP (<span id="countdown">60</span>s)
                </a>
            </span>

            <x-primary-button>Verify OTP</x-primary-button>
        </div>
    </form>

    <script>
        let seconds = 60;
        const countdown = document.getElementById('countdown');
        const link      = document.getElementById('resend-link');

        const timer = setInterval(() => {
            seconds--;
            countdown.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(timer);
                link.innerHTML = 'Resend OTP';
                link.classList.remove('text-gray-400', 'pointer-events-none');
                link.classList.add('text-indigo-600', 'underline', 'hover:text-indigo-800');
            }
        }, 1000);
    </script>
</x-guest-layout>