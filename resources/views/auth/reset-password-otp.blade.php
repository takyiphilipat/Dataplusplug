<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold text-gray-800">Reset Password</h2>
        <p class="text-sm text-gray-500 mt-1">Enter your new strong password</p>
    </div>

    {{-- Server-side errors --}}
    @if ($errors->any())
        <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 rounded px-4 py-3">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-circle mr-1"></i>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.otp.reset') }}" id="reset-form">
        @csrf

        {{-- New Password --}}
        <div>
            <x-input-label for="password" :value="__('New Password')" />
            <div class="mt-1" style="position: relative;">
                <x-text-input id="password" name="password" type="password"
                    class="block w-full" style="padding-right: 2.8rem;" required autofocus />
                <span onclick="togglePassword('password', 'eye1')"
                    style="position: absolute; top: 50%; right: 0.75rem; transform: translateY(-50%); cursor: pointer; color: #9ca3af; z-index: 10;">
                    <i id="eye1" class="bi bi-eye" style="font-size: 1.1rem;"></i>
                </span>
            </div>

            {{-- Live Password Rules — start red with X --}}
            <ul class="mt-3 space-y-1 text-xs" style="list-style: none; padding-left: 0;">
                <li id="rule-length" style="color: #ef4444;"><i class="bi bi-x-circle mr-1"></i> At least 8 characters</li>
                <li id="rule-upper"  style="color: #ef4444;"><i class="bi bi-x-circle mr-1"></i> One uppercase letter (A-Z)</li>
                <li id="rule-lower"  style="color: #ef4444;"><i class="bi bi-x-circle mr-1"></i> One lowercase letter (a-z)</li>
                <li id="rule-number" style="color: #ef4444;"><i class="bi bi-x-circle mr-1"></i> One number (0-9)</li>
                <li id="rule-symbol" style="color: #ef4444;"><i class="bi bi-x-circle mr-1"></i> One special character (!@#$...)</li>
            </ul>

            {{-- Inline password error on submit --}}
            <p id="password-error" class="mt-2 text-xs" style="color: #ef4444; display: none;">
                <i class="bi bi-exclamation-circle mr-1"></i>
                <span id="password-error-msg"></span>
            </p>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirm Password --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <div class="mt-1" style="position: relative;">
                <x-text-input id="password_confirmation" name="password_confirmation"
                    type="password" class="block w-full" style="padding-right: 2.8rem;" required />
                <span onclick="togglePassword('password_confirmation', 'eye2')"
                    style="position: absolute; top: 50%; right: 0.75rem; transform: translateY(-50%); cursor: pointer; color: #9ca3af; z-index: 10;">
                    <i id="eye2" class="bi bi-eye" style="font-size: 1.1rem;"></i>
                </span>
            </div>

            <p id="match-msg" class="mt-1 text-xs" style="color: #9ca3af;"></p>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Submit --}}
        <div class="mt-5">
            <x-primary-button class="w-full justify-center">
                Reset Password
            </x-primary-button>
        </div>
    </form>

    <script>
        function togglePassword(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon  = document.getElementById(iconId);
            const isPassword = field.type === 'password';
            field.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('bi-eye',      !isPassword);
            icon.classList.toggle('bi-eye-slash', isPassword);
        }

        const passwordInput  = document.getElementById('password');
        const confirmInput   = document.getElementById('password_confirmation');
        const matchMsg       = document.getElementById('match-msg');
        const passwordError  = document.getElementById('password-error');
        const passwordErrMsg = document.getElementById('password-error-msg');

        const rules = {
            'rule-length': { test: v => v.length >= 8,           msg: 'Password must be at least 8 characters.' },
            'rule-upper':  { test: v => /[A-Z]/.test(v),         msg: 'Add at least one uppercase letter (A-Z).' },
            'rule-lower':  { test: v => /[a-z]/.test(v),         msg: 'Add at least one lowercase letter (a-z).' },
            'rule-number': { test: v => /[0-9]/.test(v),         msg: 'Add at least one number (0-9).' },
            'rule-symbol': { test: v => /[^A-Za-z0-9]/.test(v), msg: 'Add at least one special character (!@#$...).' },
        };

        function checkRules(val) {
            let allPass = true;

            Object.entries(rules).forEach(([id, rule]) => {
                const el   = document.getElementById(id);
                const icon = el.querySelector('i');
                const pass = rule.test(val);

                if (pass) {
                    // Green
                    el.style.color     = '#22c55e';
                    icon.className     = 'bi bi-check-circle mr-1';
                } else {
                    // Red
                    el.style.color     = '#ef4444';
                    icon.className     = 'bi bi-x-circle mr-1';
                    allPass            = false;
                }
            });

            return allPass;
        }

        function checkMatch() {
            const pass    = passwordInput.value;
            const confirm = confirmInput.value;

            if (confirm.length === 0) {
                matchMsg.textContent = '';
                return false;
            }

            if (pass === confirm) {
                matchMsg.textContent = '✓ Passwords match';
                matchMsg.style.color = '#22c55e';
                return true;
            } else {
                matchMsg.textContent = '✗ Passwords do not match';
                matchMsg.style.color = '#ef4444';
                return false;
            }
        }

        passwordInput.addEventListener('input', function () {
            checkRules(this.value);
            passwordError.style.display = 'none';
            checkMatch();
        });

        confirmInput.addEventListener('input', checkMatch);

        document.getElementById('reset-form').addEventListener('submit', function (e) {
            const val     = passwordInput.value;
            const allPass = checkRules(val);
            const isMatch = checkMatch();

            if (!allPass) {
                e.preventDefault();
                const firstFail = Object.values(rules).find(rule => !rule.test(val));
                passwordErrMsg.textContent      = firstFail.msg;
                passwordError.style.display     = 'block';
                passwordError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            if (!isMatch) {
                e.preventDefault();
                matchMsg.textContent = '✗ Passwords do not match. Please re-enter.';
                matchMsg.style.color = '#ef4444';
                confirmInput.focus();
            }
        });
    </script>
</x-guest-layout>