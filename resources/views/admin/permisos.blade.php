@extends('layouts.app')

@section('title', 'Gestión de Profesionales')

@section('content')
<div class="container mx-auto p-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h1 class="text-2xl font-bold text-gray-900">👥 Gestión de Profesionales</h1>
        <a href="{{ route('profesionales.create') }}" class="btn-primary inline-flex items-center gap-2">
            Crear Profesional
        </a>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLA DE PROFESIONALES --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase border-b border-gray-200">
                        <th class="py-3 px-6 font-medium">Nombre</th>
                        <th class="py-3 px-6 font-medium">Rol</th>
                        <th class="py-3 px-6 font-medium text-center">Permiso</th>
                        <th class="py-3 px-6 font-medium text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($profesionales as $prof)
                        <tr class="hover:bg-gray-50 transition">
                            {{-- NOMBRE --}}
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-brand-green flex items-center justify-center text-brand-blue font-bold text-sm">
                                        {{ strtoupper(substr($prof->nombre, 0, 1)) }}{{ strtoupper(substr($prof->apellidos, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $prof->nombre }} {{ $prof->apellidos }}</p>
                                        <p class="text-xs text-gray-500">{{ $prof->email }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- ROL --}}
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 text-xs rounded-full bg-purple-100 text-purple-700 font-medium uppercase">
                                    {{ $prof->rol }}
                                </span>
                            </td>

                            {{-- ESTADO PERMISO --}}
                            <td class="py-4 px-6 text-center">
                                @if($prof->puede_gestionar)
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">✅ Activo</span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">❌ Inactivo</span>
                                @endif
                            </td>

                            {{-- ACCIÓN --}}
                            <td class="py-4 px-6 text-center">
                                <div class="flex justify-center gap-2">
                                    {{-- HORARIO --}}
                                    <button type="button" 
                                            onclick="abrirModalHorario({{ $prof->id }}, '{{ addslashes($prof->nombre) }} {{ addslashes($prof->apellidos) }}')"
                                            class="px-3 py-1 bg-purple-100 hover:bg-purple-200 text-purple-700 text-xs font-medium rounded-lg transition"
                                            title="Configurar horario">
                                        🕐 Horario
                                    </button>

                                    {{-- CAMBIAR CONTRASEÑA --}}
                                    <button type="button" 
                                            onclick="abrirModalPassword({{ $prof->id }}, '{{ addslashes($prof->nombre) }} {{ addslashes($prof->apellidos) }}')"
                                            class="px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 text-xs font-medium rounded-lg transition"
                                            title="Cambiar contraseña">
                                        🔑 Cambiar Pass
                                    </button>

                                    {{-- ACTIVAR/DESACTIVAR --}}
                                    <form action="{{ route('admin.permisos.update', $prof->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        @if($prof->puede_gestionar)
                                            <button type="submit" class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 text-xs font-medium rounded-lg transition">❌ Quitar</button>
                                        @else
                                            <button type="submit" class="px-3 py-1 bg-green-100 hover:bg-green-200 text-green-700 text-xs font-medium rounded-lg transition">✅ Activar</button>
                                        @endif
                                    </form>

                                    {{-- ELIMINAR --}}
                                    <form action="{{ route('profesionales.destroy', $prof->id) }}" method="POST" onsubmit="return confirm('¿Eliminar?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-500">
                                <p class="text-lg">No hay profesionales registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL CONTRASEÑA --}}
<div id="modal-password" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-brand-blue">🔑 Nueva Contraseña</h3>
            <button type="button" onclick="cerrarModalPassword()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        
        <p class="text-sm text-gray-600 mb-4">Para: <span id="nombre-profesional" class="font-semibold"></span></p>

        <form id="form-password" method="POST">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                <input type="password" name="password" required minlength="8" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="cerrarModalPassword()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalPassword(id, nombre) {
    document.getElementById('nombre-profesional').textContent = nombre;
    document.getElementById('form-password').action = '/admin/profesionales/' + id + '/update-password';
    document.getElementById('modal-password').classList.remove('hidden');
    document.getElementById('modal-password').style.display = 'flex';
}

function cerrarModalPassword() {
    document.getElementById('modal-password').classList.add('hidden');
    document.getElementById('modal-password').style.display = 'none';
    document.getElementById('form-password').reset();
}

function abrirModalHorario(id, nombre) {
    alert('Horario de: ' + nombre);
}

document.getElementById('modal-password').addEventListener('click', function(e) {
    if (e.target === this) cerrarModalPassword();
});
</script>
@endsection