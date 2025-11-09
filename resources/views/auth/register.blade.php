<x-layouts.guest title="Register" meta-description="Register an account">
    <form id="register-form" method="POST" action="{{ route('register') }}">
        @csrf

        <h1 class="h4 text-center mb-4">Create your account</h1>

        <div class="mt-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" autofocus />
            <x-input-error :messages="$errors->get('email')"/>
        </div>

        <div class="mt-3">
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')"/>
        </div>

        <div class="mt-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')"/>
        </div>

        <!-- Confirm Password -->
        <div class="mt-3">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')"/>
        </div>

        <div class="mt-4">
            <button
                    class="g-recaptcha btn btn-dark w-100 py-3 fw-bold"
                    data-sitekey="{{ config('custom.services.recaptcha.site_key') }}"
                    data-callback="onSubmit"
                    data-action="register"
                    type="submit"
            >
                REGISTER
            </button>
        </div>
    </form>

    <hr class="my-4">

    <div class="text-center">
        Already have an account?
        <a href="{{ route('login') }}" class="fw-bold">Log in</a>
    </div>

    @if (! app()->isLocal())
        <script src="https://www.google.com/recaptcha/api.js"></script>
        <script>
          function onSubmit (token) {
            document.getElementById('register-form').submit()
          }
        </script>
    @endif
</x-layouts.guest>
