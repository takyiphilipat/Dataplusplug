<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Enter your email and we'll send you a 6-digit OTP to reset your password.
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm font-medium text-green-600">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mt-4">
            <x-primary-button>Send OTP</x-primary-button>
        </div>
    </form>
</x-guest-layout>