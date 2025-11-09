<x-layouts.guest title="Forgot Password" meta-description="Resolve forgot password">
    <h1 class="h4 text-center mb-4">Forgot Password</h1>

    <div class="smaller mt-3 mb-4">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-dark w-100 py-3 fw-bold">
                EMAIL PASSWORD RESET LINK
            </button>
        </div>
    </form>

    <hr class="my-4">

    <div class="text-center">
        <a href="{{ route('login') }}" class="fw-bold">Return to Log In</a>
    </div>
</x-layouts.guest>
