<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ __('Welcome') }} - {{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @fonts

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-dark">
    <div class="container-fluid">
        <h1 class="text-secondary">Awakin Enviro Scribe</h1>

        {{-- Dismissable Banner --}}
        <div class="col-12">
            <div class="alert alert-warning alert-dismissable d-flex justify-content-between fade show" role="alert">
                <span>Warning: Enviro Scribe is under-developement</span>
                <button data-bs-dismiss="alert" class="btn-close" aria-label="close"></button>
            </div>
        </div>

        <div class="col-12">
            <p class="text-secondary">A description library and generator application for use with the Awakin
                web-based
                survival RPG</p>
        </div>

        <main>
            {{ $slot }}
        </main>
    </div>
</body>

</html>
