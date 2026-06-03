@extends('layouts.app')

@section('title', 'Panel de Control')

@section('content')
<div class="container mx-auto p-6">

    {{-- BIENVENIDA --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            Bienvenido, {{ Auth::user()->nombre }}
        </h1>
        <p class="text-gray-600">
            {{ now()->format('l, d \d\e F \d\e Y') }}
        </p>
    </div>

    {{-- KPIs / ESTADÍSTICAS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        {{-- Total Citas --}}
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Citas</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $citasTotal }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Pendientes --}}
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Pendientes</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $citasPendientes }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Citas Hoy --}}
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Citas Hoy</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $citasHoy }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- PRÓXIMAS CITAS --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 mb-8">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">Próximas Citas</h2>
        </div>

        <div class="p-6">
            @if($proximasCitas->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-sm text-gray-500 border-b border-gray-200">
                                <th class="pb-3 font-medium">Paciente</th>
                                <th class="pb-3 font-medium">Profesional</th>
                                <th class="pb-3 font-medium">Servicio</th>
                                <th class="pb-3 font-medium">Fecha</th>
                                <th class="pb-3 font-medium">Tipo</th>
                                <th class="pb-3 font-medium">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($proximasCitas as $cita)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-3 text-gray-900">
                                        {{ $cita->usuario->nombre ?? '—' }} {{ $cita->usuario->apellidos ?? '' }}
                                    </td>
                                    <td class="py-3 text-gray-700">
                                        {{ $cita->profesional->nombre ?? '—' }}
                                    </td>
                                    <td class="py-3 text-gray-700">
                                        {{ $cita->servicio->nombre ?? '—' }}
                                    </td>
                                    <td class="py-3 text-gray-700">
                                        {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $cita->tipo === 'online' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                            {{ ucfirst($cita->tipo) }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full 
                                            {{ $cita->estado === 'pendiente' ? 'bg-yellow-100 text-yellow-700' : 
                                               ($cita->estado === 'completada' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                                            {{ ucfirst($cita->estado) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Ver más --}}
                <div class="mt-4 text-center">
                    <a href="{{ route('citas.index') }}" class="text-green-600 hover:text-green-700 font-medium text-sm">
                        Ver todas las citas →
                    </a>
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500">No hay citas pendientes</p>
                </div>
            @endif
        </div>
    </div>

    {{-- ACCESOS RÁPIDOS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        @if(Auth::user()->rol === 'paciente')
            <a href="{{ route('citas.create') }}" class="bg-white rounded-xl shadow-md p-6 border border-gray-100 hover:border-green-300 transition group">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Nueva Cita</h3>
                <p class="text-sm text-gray-600">Reserva una cita con un profesional</p>
            </a>
        @endif

        @if(Auth::user()->is_admin || Auth::user()->puede_gestionar)
            <a href="{{ route('citas.index') }}" class="bg-white rounded-xl shadow-md p-6 border border-gray-100 hover:border-green-300 transition group">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Gestionar Citas</h3>
                <p class="text-sm text-gray-600">Ver y administrar todas las citas</p>
            </a>
        @endif

        <a href="{{ route('profile.edit') }}" class="bg-white rounded-xl shadow-md p-6 border border-gray-100 hover:border-blue-300 transition group">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Mi Perfil</h3>
            <p class="text-sm text-gray-600">Editar datos y contraseña</p>
        </a>
    </div>

</div>
@endsection