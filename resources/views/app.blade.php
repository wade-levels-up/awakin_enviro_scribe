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
        <div class="row row-cols-3 p-2 gy-3">
            <div class="col-12">
                <p class="text-secondary">A description library and generator application for use with the Awakin
                    web-based
                    survival RPG</p>
            </div>
            <div class="col-12">
                <p class="text-secondary">
                    A description can be provided that describes an environment. Enviro-Scribe will use AI to generate
                    new
                    descriptions
                    from images or existing descriptions.
                </p>
            </div>
            <div class="col-12">
                <p class="text-secondary">
                    These descriptions will be used in-game when the character observes the environment around them
                </p>
            </div>

            {{-- Login --}}
            <div class="col-3 offset-5">
                <form class="text-white d-flex flex-column gap-2" action="/login" method="POST">
                    @csrf
                    <h2>Login</h2>

                    {{-- Email --}}
                    <div>
                        <label class="form-label form-label-sm" for="email">Email</label>
                        <input class="form-control form-control-sm" name="email" type="email" id="email">
                    </div>


                    {{-- Password --}}
                    <div>
                        <label class="form-label form-label-sm" for="password">Password</label>
                        <input class="form-control form-control-sm" name="password" type="password" id="password">
                    </div>

                    <div class="row row-cols-2">
                        <div class="col-6 offset-6">
                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
