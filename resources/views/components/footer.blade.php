<footer id="footer" class="mt-3">
    <div class="container px-4">
        <div class="row gy-3">
            <div class="col-md-4">
                {{--<a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo-white.svg') }}" height="24" alt="Logo">
                </a>--}}

                <h2 class="h4 footer-brand">
                    <a href="{{ route('home') }}" class="link-light link-underline-opacity-0">{{ config('app.name') }}</a>
                </h2>

                <p class="mt-3">Slogan</p>

                <p>email@address.com</p>

                <p>© {{ config('app.name') }} {{ date('Y') }}</p>
            </div>

            <div class="col-md">
                <div class="footer-header">NAVIGATION</div>

                <nav class="nav flex-column">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                    <a class="nav-link" href="{{ route('pages.about') }}">About</a>
                </nav>
            </div>

            <div class="col-md">
                <div class="footer-header">ACCOUNT</div>

                <nav class="nav flex-column">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                </nav>
            </div>

            <div class="col-md">
                <div class="footer-header">LEGAL</div>

                <nav class="nav flex-column">
                    <a class="nav-link" href="{{ route('pages.terms') }}">Terms of Service</a>
                    <a class="nav-link" href="{{ route('pages.privacy') }}">Privacy Policy</a>
                </nav>
            </div>
        </div>
    </div>
</footer>
