<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/sass/app.scss', 'resources/js/app.js'])
        @endif

        @livewireStyles
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container">
                <a class="navbar-brand" href="#">MiApp</a>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link hover-effect" href="#">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link hover-effect" href="#">Perfil</a></li>
                    <li class="nav-item"><a class="nav-link hover-effect" href="#">Configuración</a></li>
                </ul>
            </div>
        </nav>

        <main class="container">
            {{ $slot }}
        </main>

        @livewireScripts
    </body>
</html>
