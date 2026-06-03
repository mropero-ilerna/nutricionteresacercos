@extends('layouts.guest')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="space-y-6">

    {{-- ENCABEZADO --}}
    <div class="text-center">
        <h2 class="text-2xl font-bold text-gray-900">
            Iniciar Sesión
        </h2>
        <p class="mt-2 text-sm text-gray-600">
            Accede a tu cuenta de Reservas de NutriciónTeresaCercos
        </p>
    </div>

    {{-- MENSAJES DE ERROR --}}
    @if(session('status'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORMULARIO DE LOGIN --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                Correo electrónico
            </label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                value="{{ old('email') }}" 
                required 
                autofocus
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition @error('email') border-red-500 @enderror"
                placeholder="tu@email.com"
            >
            @error('email')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Contraseña --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                Contraseña
            </label>
            <input 
                type="password" 
                name="password" 
                id="password" 
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition @error('password') border-red-500 @enderror"
                placeholder="••••••••"
            >
            @error('password')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Recordarme --}}
        <div class="flex items-center">
            <input 
                type="checkbox" 
                name="remember" 
                id="remember"
                class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
            >
            <label for="remember" class="ml-2 block text-sm text-gray-700">
                Recordarme
            </label>
        </div>

        {{-- Botón de entrar --}}
        <button 
            type="submit" 
            class="w-full btn-primary py-3 px-4"
        >
            Entrar al Panel
        </button>
    </form>

</div>
@endsection