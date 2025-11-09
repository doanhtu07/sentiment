<nav class="essence-navbar navbar navbar-expand-md mt-2">
    <div class="container px-4">
        <a class="navbar-brand pe-md-2" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.svg') }}" height="40" alt="Logo" style="margin-top: -8px;">

            {{--@if ($public)
                <img src="{{ asset('images/logo.svg') }}" height="40" alt="Logo" style="margin-top: -8px;">
            @else
                {{ config('app.name') }}
            @endif--}}
        </a>

        <button class="navbar-toggler btn btn-phantom-secondary border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}" style="box-shadow: none;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbar">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link px-md-3 fw-medium" href="{{ route('dashboard') }}">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-md-3 fw-medium" href="#">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-md-3 fw-medium" href="#">Contact Us</a>
                </li>
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto">
                {{-- Unauthenticated users --}}
                @guest
                    <!-- Authentication Links -->
                    {{--<li class="nav-item">
                        <a class="nav-link fw-medium" href="{{ route('login') }}">{{ __('Login') }}</a>
                    </li>

                    @if (Route::has('register'))
                        <li class="nav-item ms-0 ms-md-3 mt-2 mt-md-0">
                            <a class="btn btn-dark" href="{{ route('register') }}">Sign Up</a>
                        </li>
                    @endif--}}
                @endguest

                {{-- Authenticated users --}}
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa-fw fa-solid fa-user"></i>
                            {{ auth()->user()->name }}
                            <span class="caret"></span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end fade">
                            <a href="{{ route('dashboard') }}" class="dropdown-item">
                                <i class="fa-fw fa-solid fa-gauge-simple-high"></i>
                                Dashboard
                            </a>

                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <i class="fa-fw fa-solid fa-user"></i>
                                {{ __('Profile') }}
                            </a>

                            <div class="dropdown-divider"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="fa-fw fa-solid fa-sign-out-alt"></i>
                                    {{ __('Logout') }}
                                </a>
                            </form>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
