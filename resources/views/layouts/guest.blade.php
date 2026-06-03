<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ReservasNutrición')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50">
    
    <!-- Contenedor centrado para login/register -->
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        
        <!-- Logo -->
        <div class="mb-6">
            <a href="/" class="flex items-center gap-2">
                <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center shadow-md">
                    <span class="text-white font-bold text-xl">NTC</span>
                </div>
            </a>
        </div>

        <!-- Tarjeta de contenido (login/register) -->
        <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-lg overflow-hidden sm:rounded-2xl border border-gray-100">
            @yield('content')
        </div>

        <!-- Footer pequeño -->
        <p class="mt-8 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} NutriciónTeresaCercos
        </p>
    </div>

</body>
</html>