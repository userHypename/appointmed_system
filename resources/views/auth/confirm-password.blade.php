<x-guest-layout>
    <div class="mb-3 text-muted" style="font-size: 14px;">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" class="fw-normal" />

            <x-text-input id="password" :class="$errors->get('password') ? 'is-invalid' : ''" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="text-end mt-3">
            <x-primary-button class="py-2" style="font-size: 14px;">
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
