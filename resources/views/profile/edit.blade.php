@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="max-w-5xl mx-auto p-6 space-y-8">

    {{-- ENCABEZADO --}}
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">Mi Perfil</h1>
        @if(session('status') === 'profile-updated')
            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                ✓ Perfil actualizado
            </span>
        @endif
    </div>

    {{-- TARJETA DE PERFIL --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row items-center gap-6">
            
            {{-- Avatar --}}
            <div class="relative">
                <img src="https://ui-avatars.com/api/?name={{ $user->nombre }}+{{ $user->apellidos }}&size=120&background=48BB98&color=fff"
                    class="w-24 h-24 rounded-full shadow-md border-4 border-white">
                <span class="absolute bottom-0 right-0 w-6 h-6 bg-green-500 rounded-full border-2 border-white"></span>
            </div>

            {{-- Info --}}
            <div class="flex-1 text-center md:text-left">
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $user->nombre }} {{ $user->apellidos }}
                </h2>
                <p class="text-gray-600 mt-1">{{ $user->email }}</p>
                <div class="flex items-center justify-center md:justify-start gap-2 mt-2">
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                        {{ ucfirst($user->rol) }}
                    </span>
                    @if($user->puede_gestionar)
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                            Puede gestionar
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- SECCIÓN DE CONFIGURACIÓN (ACORDEONES) --}}
    <div class="space-y-6">
        
        {{-- ✏️ EDITAR PERFIL --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
            <button onclick="toggleAcordeon('perfil')" 
                    class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition">
                <span class="font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Editar perfil
                </span>
                <svg id="icon-perfil" class="w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div id="perfil" class="hidden p-6 space-y-4">
                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $user->nombre) }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Apellidos</label>
                        <input type="text" name="apellidos" value="{{ old('apellidos', $user->apellidos) }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>

                    <button type="submit" class="btn-primary w-full">Guardar cambios</button>
                </form>
            </div>
        </div>

        {{-- 🔒 CAMBIAR CONTRASEÑA --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
            <button onclick="toggleAcordeon('password')" 
                    class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition">
                <span class="font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Cambiar contraseña
                </span>
                <svg id="icon-password" class="w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div id="password" class="hidden p-6 space-y-4">
                <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña actual</label>
                        <input type="password" name="current_password" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nueva contraseña</label>
                        <input type="password" name="password" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                    </div>

                    <button type="submit" class="btn-secondary w-full">Actualizar contraseña</button>
                </form>
            </div>
        </div>
    </div>

    {{-- HISTORIAL DE CITAS --}}
    <div class="mt-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Historial de Citas</h3>
        <p class="text-sm text-gray-500 mb-4">
            @if(Auth::user()->is_admin)
                Últimas {{ $historialCitas->count() }} citas completadas (todos los profesionales)
            @else
                Tus últimas {{ $historialCitas->count() }} citas completadas
            @endif
        </p>
        
        @if($historialCitas->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Fecha</th>
                            @if(Auth::user()->is_admin)
                                <th class="px-4 py-3 text-left">Paciente</th>
                                <th class="px-4 py-3 text-left">Profesional</th>
                            @else
                                <th class="px-4 py-3 text-left">Paciente</th>
                            @endif
                            <th class="px-4 py-3 text-left">Servicio</th>
                            <th class="px-4 py-3 text-left">Tipo</th>
                            <th class="px-4 py-3 text-left">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($historialCitas as $cita)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y H:i') }}
                                </td>
                                
                                @if(Auth::user()->is_admin)
                                    <td class="px-4 py-3">
                                        <div>
                                            <p class="font-medium">{{ $cita->paciente?->nombre ?? '—' }}</p>
                                            <p class="text-xs text-gray-500">{{ $cita->paciente?->email ?? '' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $cita->profesional?->nombre ?? '—' }} {{ $cita->profesional?->apellidos ?? '' }}
                                    </td>
                                @else
                                    <td class="px-4 py-3">
                                        <p class="text-xs text-gray-500">📧 {{ $cita->paciente?->email ?? '' }}</p>
                                        <p class="text-[10px] text-gray-400">Identidad protegida</p>
                                    </td>
                                @endif
                                
                                <td class="px-4 py-3">{{ $cita->servicio?->nombre ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $cita->tipo === 'online' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                        {{ ucfirst($cita->tipo) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        ✓ Completada
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 text-center">
                <a href="{{ route('citas.historial') }}" class="text-brand-green hover:text-brand-green-dark font-medium text-sm">
                    Ver todo el historial →
                </a>
            </div>
        @else
            <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
                <p>No tienes citas completadas aún</p>
            </div>
        @endif
    </div>

    {{-- ⚠️ ELIMINAR CUENTA (solo si no es admin) --}}
    @if(!$user->is_admin)
    <div class="bg-white rounded-2xl shadow-md border border-red-200 overflow-hidden">
        <div class="p-6 border-b border-red-200 bg-red-50">
            <h3 class="text-xl font-bold text-red-700">Zona de peligro</h3>
            <p class="text-sm text-red-600 mt-1">Acciones irreversibles</p>
        </div>
        <div class="p-6">
            <button onclick="toggleSection('delete')" 
                    class="text-red-600 hover:text-red-700 font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Eliminar mi cuenta
            </button>

            <div id="delete" class="hidden mt-4 p-4 bg-red-50 rounded-lg border border-red-200">
                <p class="text-sm text-red-700 mb-4">
                    ⚠️ Esta acción no se puede deshacer. Se eliminarán todos tus datos.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-3">
                    @csrf
                    @method('DELETE')
                    <input type="password" name="password" placeholder="Tu contraseña para confirmar" 
                           class="w-full px-4 py-2 border border-red-300 rounded-lg focus:ring-2 focus:ring-red-500">
                    @error('userDeletion.password') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition">
                        Sí, eliminar mi cuenta
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

</div>

{{-- SCRIPT PARA ACORDEONES --}}
<script>
function toggleAcordeon(id) {
    const clicked = document.getElementById(id);
    const clickedIcon = document.getElementById('icon-' + id);
    
    // Verificar si el que se clickeó está actualmente abierto
    const estaAbierto = clicked && !clicked.classList.contains('hidden');
    
    // Lista de TODOS los acordeones
    const todos = ['perfil', 'password'];
    
    // 1. Cerrar TODOS primero
    todos.forEach(function(secId) {
        const el = document.getElementById(secId);
        const icon = document.getElementById('icon-' + secId);
        
        if (el) {
            el.classList.add('hidden');
        }
        if (icon) {
            icon.style.transform = 'rotate(0deg)';
        }
    });
    
    // 2. Si el clickeado NO estaba abierto, abrirlo ahora
    if (!estaAbierto) {
        if (clicked) {
            clicked.classList.remove('hidden');
        }
        if (clickedIcon) {
            clickedIcon.style.transform = 'rotate(180deg)';
        }
    }
    // Si ya estaba abierto, se queda cerrado (no hacemos nada más)
}

function toggleSection(id) {
    const el = document.getElementById(id);
    if (el) {
        el.classList.toggle('hidden');
    }
}
</script>
@endsection