@extends('layouts.app')

@section('title', 'Gestión de Roles')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    
    {{-- ENCABEZADO MEJORADO --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">🛡️ Gestión de Roles</h1>
            <p class="text-gray-500 mt-1">Define permisos y capacidades para cada tipo de usuario.</p>
        </div>
        <div class="flex gap-3">
            {{-- Botón para cargar roles básicos si la tabla está vacía --}}
            <form action="{{ route('admin.roles.seed') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium transition text-sm flex items-center gap-2">
                    🔄 Cargar Roles Básicos
                </button>
            </form>
            
            <button onclick="abrirModalCrear()" class="btn-primary px-6 py-2 rounded-lg shadow-sm">
                 Nuevo Rol
            </button>
        </div>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
            <span>⚠️</span> {{ session('error') }}
        </div>
    @endif

    {{-- TABLA --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 text-sm uppercase border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 font-semibold">Nombre del Rol</th>
                    <th class="px-6 py-4 font-semibold text-center">Permisos Asignados</th>
                    <th class="px-6 py-4 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($roles as $rol)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900 text-lg">{{ $rol->nombre }}</div>
                        <div class="text-xs text-gray-500 font-mono bg-gray-100 px-2 py-0.5 rounded inline-block mt-1">{{ $rol->slug }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap justify-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $rol->puede_gestionar_citas ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                                {{ $rol->puede_gestionar_citas ? '✅ Gestión Citas' : '❌' }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $rol->puede_ver_historial ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400' }}">
                                {{ $rol->puede_ver_historial ? '✅ Historial' : '❌' }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $rol->puede_gestionar_pacientes ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-400' }}">
                                {{ $rol->puede_gestionar_pacientes ? '✅ Pacientes' : '❌' }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="abrirModalEditar({{ json_encode($rol) }})" 
                                    class="w-9 h-9 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition" title="Editar">
                                ✎
                            </button>
                            
                            <form action="{{ route('admin.roles.destroy', $rol->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro? Se eliminará el rol.');">
                                @csrf @method('DELETE')
                                <button type="submit" 
                                        class="w-9 h-9 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 flex items-center justify-center transition" title="Eliminar">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-12 text-center">
                        <div class="text-gray-400">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            <p class="text-lg font-medium">No hay roles registrados</p>
                            <p class="text-sm mt-1">Usa el botón "Cargar Roles Básicos" para empezar.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL CREAR/EDITAR --}}
<div id="modal-rol" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 p-6 transform transition-all">
        <h3 class="text-xl font-bold mb-4 text-brand-blue" id="modal-title">➕ Nuevo Rol</h3>
        <form id="form-rol" method="POST">
            @csrf
            <input type="hidden" name="_method" id="method-field">

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-700">Nombre del Rol *</label>
                <input type="text" name="nombre" id="nombre" required placeholder="Ej: Fisioterapeuta" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-green focus:border-brand-green">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-700">Slug (Identificador) *</label>
                <input type="text" name="slug" id="slug" required pattern="[a-z0-9_]+" title="Solo minúsculas, números y guiones bajos" placeholder="Ej: fisioterapeuta" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-green focus:border-brand-green">
                <p class="text-xs text-gray-500 mt-1">Identificador único para el sistema (sin espacios ni mayúsculas).</p>
            </div>

            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <p class="text-sm font-bold text-gray-700 mb-3 border-b pb-2">Permisos del Rol:</p>
                <label class="flex items-center gap-3 cursor-pointer mb-2">
                    <input type="checkbox" name="puede_gestionar_citas" id="perm_citas" class="w-4 h-4 text-brand-green rounded focus:ring-brand-green">
                    <span class="text-sm text-gray-700">Puede gestionar citas (crear, editar)</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer mb-2">
                    <input type="checkbox" name="puede_ver_historial" id="perm_historial" class="w-4 h-4 text-brand-green rounded focus:ring-brand-green">
                    <span class="text-sm text-gray-700">Puede ver historial completo</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="puede_gestionar_pacientes" id="perm_pacientes" class="w-4 h-4 text-brand-green rounded focus:ring-brand-green">
                    <span class="text-sm text-gray-700">Puede ver datos de pacientes</span>
                </label>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="cerrarModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium">Cancelar</button>
                <button type="submit" class="btn-primary px-6 py-2 shadow-md">Guardar Rol</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalCrear() {
    document.getElementById('modal-title').textContent = '➕ Nuevo Rol';
    document.getElementById('form-rol').action = "{{ route('admin.roles.store') }}";
    document.getElementById('method-field').value = '';
    document.getElementById('nombre').value = '';
    document.getElementById('slug').value = '';
    document.getElementById('perm_citas').checked = false;
    document.getElementById('perm_historial').checked = false;
    document.getElementById('perm_pacientes').checked = false;
    
    document.getElementById('modal-rol').classList.remove('hidden');
    document.getElementById('modal-rol').classList.add('flex');
}

function abrirModalEditar(rol) {
    document.getElementById('modal-title').textContent = '✏️ Editar Rol: ' + rol.nombre;
    document.getElementById('form-rol').action = "/admin/roles/" + rol.id;
    document.getElementById('method-field').value = 'PUT';
    document.getElementById('nombre').value = rol.nombre;
    document.getElementById('slug').value = rol.slug;
    document.getElementById('perm_citas').checked = rol.puede_gestionar_citas;
    document.getElementById('perm_historial').checked = rol.puede_ver_historial;
    document.getElementById('perm_pacientes').checked = rol.puede_gestionar_pacientes;
    
    document.getElementById('modal-rol').classList.remove('hidden');
    document.getElementById('modal-rol').classList.add('flex');
}

function cerrarModal() {
    document.getElementById('modal-rol').classList.add('hidden');
    document.getElementById('modal-rol').classList.remove('flex');
}

document.getElementById('modal-rol')?.addEventListener('click', function(e) {
    if (e.target === this) cerrarModal();
});
</script>
@endsection