<x-guest-layout>

    <div class="mb-4 text-sm text-gray-600">
        Enter the 6-digit code sent to <strong>{{ session('reg_email') }}</strong>.
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm font-medium text-green-600">
            <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 text-sm font-medium text-red-600">
            <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first('otp') }}
        </div>
    @endif

    <form id="otp-form" method="POST" action="{{ route('register.verify') }}">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Verification Code
            </label>

            <input
                type="text"
                id="otp"
                name="otp"
                maxlength="6"
                inputmode="numeric"
                autocomplete="one-time-code"
                required
                autofocus
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-center text-xl tracking-widest font-bold @error('otp') border-red-500 @enderror"
            >
        </div>

        <p class="mt-2 text-xs text-gray-400">
            <i class="fas fa-clock me-1"></i> Expires in 10 minutes
        </p>

        <div class="mt-4 flex items-center justify-between">
            <a id="resend-link"
               href="{{ route('register') }}"
               class="text-sm text-gray-400"
               style="pointer-events: none;">
                Resend (<span id="countdown">60</span>s)
            </a>

            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md text-white text-xs uppercase hover:bg-gray-700">
                Verify & Register
            </button>
        </div>
    </form>

    <script>
        const otpInput = document.getElementById('otp');

        otpInput.addEventListener('input', function () {
            // Only allow digits
            this.value = this.value.replace(/[^0-9]/g, '');

            // Auto-submit when 6 digits entered
            if (this.value.length === 6) {
                this.form.submit(); // ✅ normal submit (keeps CSRF valid)
            }
        });

        // Countdown timer
        let seconds = 60;
        const countdown = document.getElementById('countdown');
        const link      = document.getElementById('resend-link');

        const timer = setInterval(() => {
            seconds--;
            countdown.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(timer);
                link.innerHTML = 'Resend OTP';
                link.style.pointerEvents = 'auto';
                link.classList.remove('text-gray-400');
                link.classList.add('text-indigo-600', 'underline');
            }
        }, 1000);
    </script>

</x-guest-layout>
