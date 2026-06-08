@extends('layouts.app')

@section('title', 'Tipos de Sesión')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">🧩 Tipos de Sesión</h1>
        <button onclick="abrirModalNuevo()" class="btn-primary inline-flex items-center gap-2">
            ✨ Nuevo Tipo
        </button>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    {{-- TABLA --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
                <tr>
                    <th class="py-3 px-6">Nombre</th>
                    <th class="py-3 px-6">Área</th>  {{-- ✅ NUEVA COLUMNA --}}
                    <th class="py-3 px-6">Duración</th>
                    <th class="py-3 px-6">Descripción</th>
                    <th class="py-3 px-6 text-center">Estado</th>
                    <th class="py-3 px-6 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tipos as $tipo)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $tipo->nombre }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full bg-brand-blue/10 text-brand-blue">
                            {{ ucfirst($tipo->area) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $tipo->duracion_minutos }} min</td>
                    <td class="px-6 py-4 text-gray-500 text-sm">{{ Str::limit($tipo->descripcion, 50) }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 text-xs rounded-full whitespace-nowrap {{ $tipo->activa ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $tipo->activa ? '✅ Activo' : '⚪ Inactivo' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="abrirModalEditar({{ json_encode($tipo) }})" class="w-8 h-8 rounded-lg bg-blue-500 hover:bg-blue-600 text-white flex items-center justify-center">✎</button>
                            <form action="{{ route('admin.tipos-sesion.destroy', $tipo->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este tipo de sesión?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-500 hover:bg-red-600 text-white flex items-center justify-center">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="py-8 text-center text-gray-500">No hay tipos de sesión registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL NUEVO/EDITAR --}}
<div id="modal-tipo" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-lg max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-bold mb-4" id="modal-title">➕ Nuevo Tipo de Sesión</h3>
        <form id="form-tipo" method="POST">
            @csrf
            <input type="hidden" name="_method" id="method-field">
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nombre *</label>
                <input type="text" name="nombre" id="nombre" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            {{-- ✅ NUEVO CAMPO: ÁREA --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Área *</label>
                <select name="area" id="area" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Selecciona un área</option>
                    <option value="conjunta">Conjunta</option>
                    <option value="nutricion">Nutrición</option>
                    <option value="psicologia">Psicología</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Duración (minutos) *</label>
                <input type="number" name="duracion_minutos" id="duracion" required min="5" max="180" class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            
            <div class="mb-4 flex items-center gap-2" id="checkbox-activa">
                <input type="checkbox" name="activa" id="activa" value="1" checked class="w-4 h-4">
                <label for="activa" class="text-sm">Sesión activa</label>
            </div>
            
            <div class="flex justify-end gap-2">
                <button type="button" onclick="cerrarModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</button>
                <button type="submit" class="btn-primary px-6 py-2">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalNuevo() {
    document.getElementById('modal-title').textContent = '➕ Nuevo Tipo de Sesión';
    document.getElementById('form-tipo').action = "{{ route('admin.tipos-sesion.store') }}";
    document.getElementById('method-field').value = '';
    document.getElementById('nombre').value = '';
    document.getElementById('area').value = '';
    document.getElementById('duracion').value = '';
    document.getElementById('descripcion').value = '';
    document.getElementById('activa').checked = true;
    document.getElementById('modal-tipo').classList.remove('hidden');
    document.getElementById('modal-tipo').classList.add('flex');
}

function abrirModalEditar(tipo) {
    document.getElementById('modal-title').textContent = '✏️ Editar: ' + tipo.nombre;
    document.getElementById('form-tipo').action = "/admin/tipos-sesion/" + tipo.id;
    document.getElementById('method-field').value = 'PUT';
    document.getElementById('nombre').value = tipo.nombre;
    document.getElementById('area').value = tipo.area;
    document.getElementById('duracion').value = tipo.duracion_minutos;
    document.getElementById('descripcion').value = tipo.descripcion || '';
    document.getElementById('activa').checked = tipo.activa;
    document.getElementById('modal-tipo').classList.remove('hidden');
    document.getElementById('modal-tipo').classList.add('flex');
}

function cerrarModal() {
    document.getElementById('modal-tipo').classList.add('hidden');
    document.getElementById('modal-tipo').classList.remove('flex');
}

document.getElementById('modal-tipo')?.addEventListener('click', function(e) {
    if (e.target === this) cerrarModal();
});

// ✅ INTERCEPTAR ENVÍO DEL FORMULARIO
document.getElementById('form-tipo')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const method = document.getElementById('method-field').value || 'POST';
    
    // Extraer solo la ruta relativa
    const urlObj = new URL(form.action);
    const url = urlObj.pathname + urlObj.search;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    // Si el checkbox no está marcado, enviar false
    data.activa = document.getElementById('activa').checked ? 1 : 0;
    
    console.log('📤 Enviando tipo de sesión:', data);
    console.log('📍 URL:', url, 'Método:', method);
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(data)
    })
    .then(async response => {
        console.log('📥 Status:', response.status);
        console.log('📥 Content-Type:', response.headers.get('content-type'));
        
        // Verificar si la respuesta es JSON
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            // No es JSON, probablemente HTML de error 500
            const text = await response.text();
            console.error('❌ Respuesta no es JSON:', text.substring(0, 200));
            throw new Error('Error del servidor (500). Revisa los logs en Railway.');
        }
        
        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error ' + response.status);
        }
        
        return response.json();
    })
    .then(data => {
        console.log('✅ Respuesta:', data);
        
        // Mostrar notificación
        const notificacion = document.createElement('div');
        notificacion.className = 'fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-green-100 border-2 border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg';
        notificacion.textContent = '✅ ' + (data.message || 'Tipo de sesión guardado');
        document.body.appendChild(notificacion);
        
        setTimeout(() => {
            notificacion.remove();
            location.reload();
        }, 1500);
    })
    .catch(error => {
        console.error('❌ Error:', error);
        
        // Mostrar errores de validación si existen
        let mensajeError = error.message || 'Error al guardar';
        
        // Si es error de secuencia (duplicate key)
        if (mensajeError.includes('duplicate key') || mensajeError.includes('23505')) {
            mensajeError = 'Error de base de datos. Intenta resetear las secuencias en Railway Console.';
        }
        
        alert('❌ ' + mensajeError);
    });
});
</script>
@endsection