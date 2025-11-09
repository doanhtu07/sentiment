<x-layouts.guest title="Confirm Password" meta-description="Confirm your password">
    <div class="mb-4 small text-secondary">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')"/>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-dark w-100 py-3 fw-bold">
                CONFIRM
            </button>
        </div>
    </form>
</x-layouts.guest>
