@props([
    'title' => null,
    'navigation' => true,
    'adminNavigation' => false,
    'public' => false,
    'metaDescription' => '',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}">
    @endif

    {{--<meta property="og:type" content="website">
    <meta property="og:title" content="@isset($title){{ "$title | " }}@endisset{{ config('app.name') }}">
    <meta property="og:description" content="{{ $metaDescription ?? '' }}">
    <meta property="og:image" content="{{ asset('images/facebook-og-image.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">--}}

    {{--<meta name="twitter:card" content="summary">
    <meta name="twitter:site" content="">--}}

    <title>@isset($title){{ "$title | " }}@endisset{{ config('app.name') }}</title>

    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    </noscript>

    <!-- Scripts -->
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>

<body class="{{ $public ? '' : 'bg-body-secondary' }}">
    <a id="top"></a>

    <div class="d-flex flex-column min-vh-100">
        @if ($navigation)
            <x-navigation :public="$public"/>
        @endif

        {{-- Header --}}
        @isset($header)
            <header class="container px-4 mt-3 mb-1">
                {{ $header }}
            </header>
        @endisset

        {{-- Content --}}
        <main class="flex-grow-1">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <x-footer/>
    </div>
</body>
</html>
