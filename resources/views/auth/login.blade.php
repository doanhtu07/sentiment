<x-layouts.guest title="Login" meta-description="Log in to DMV Slots">
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <h1 class="h4 text-center mb-4">Log in to your account</h1>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')"/>
        </div>
        
        <div class="mt-3">
            <div class="d-flex align-items-baseline justify-content-between">
                <label for="password" class="form-label fw-medium small">Password</label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="fw-medium small">Forgot your password?</a>
                @endif
            </div>

            <input name="password" id="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror" type="password" autocomplete="current-password">
        
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mt-3 form-check">
            <input type="checkbox" class="form-check-input" name="remember" id="remember" checked>
            <label class="form-check-label" for="remember">{{ __('Remember me on this device') }}</label>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-dark w-100 py-3 fw-bold">
                LOG IN
            </button>
        </div>
    </form>

    <hr class="my-4">

    <div class="text-center">
        New to {{ config('app.name') }}?
        <a href="{{ route('register') }}" class="fw-bold">Create account</a>
    </div>
</x-layouts.guest>
