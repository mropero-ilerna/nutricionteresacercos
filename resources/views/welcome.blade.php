<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NutriciónTeresaCercos - Gestión de Citas</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xl">NTC</span>
                    </div>
                    <span class="font-bold text-xl text-gray-800">NutriciónTeresaCercos</span>
                </div>

                <!-- Solo botón de Login -->
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn-primary">
                            Iniciar sesión
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 flex-grow">
        <div class="text-center max-w-3xl mx-auto">
            <!-- Icono/Logo grande -->
            <div class="mb-8">
                <div class="w-24 h-24 bg-green-500 rounded-2xl flex items-center justify-center mx-auto shadow-lg mb-6">
                    <span class="text-white font-bold text-5xl">NTC</span>
                </div>
            </div>

            <!-- Título -->
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Gestión de Citas de NutriciónTeresaCercos
            </h1>

            <!-- Subtítulo -->
            <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                Reserva, modifica y consulta tus citas con profesionales de la salud de forma rápida, 
                segura y completamente online.
            </p>

            <!-- Único botón de acción -->
            <div class="flex justify-center mb-12">
                <a href="{{ route('login') }}" class="btn-primary text-lg px-8 py-4">
                    Acceder al Panel
                </a>
            </div>

            <!-- Características -->
            <div class="grid md:grid-cols-3 gap-8 text-left mt-16">
                <!-- Característica 1 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Gestión Rápida</h3>
                    <p class="text-gray-600 text-sm">Reserva citas en segundos y gestiona tu agenda de forma intuitiva.</p>
                </div>

                <!-- Característica 2 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Profesionales Verificados</h3>
                    <p class="text-gray-600 text-sm">Nutricionistas, psicólogos y médicos certificados a tu disposición.</p>
                </div>

                <!-- Característica 3 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">100% Seguro</h3>
                    <p class="text-gray-600 text-sm">Tus datos están protegidos con los más altos estándares de seguridad.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} NutriciónTeresaCercos. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

</body>
</html>