@extends('layouts.app')

@section('title', 'Gestión de Citas')

@section('content')
<div class="container mx-auto p-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-900">📅 Gestión de Citas</h1>
        
        {{-- BOTÓN CREAR (solo para admin o con permisos de gestión) --}}
        @if(Auth::user()->is_admin || Auth::user()->puede_gestionar)
            <a href="{{ route('citas.create') }}" class="btn-primary inline-flex items-center gap-2">
                Nueva Cita
            </a>
        @endif
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTROS --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 mb-6">
        <form method="GET" action="{{ route('citas.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            
            {{-- Buscar paciente --}}
            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar paciente</label>
                <input type="text" name="buscar_paciente" value="{{ request('buscar_paciente') }}" 
                       placeholder="Nombre, apellidos o email..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-green focus:border-brand-green">
            </div>

            {{-- Fecha desde --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Desde</label>
                <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-green focus:border-brand-green">
            </div>

            {{-- Fecha hasta --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hasta</label>
                <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-green focus:border-brand-green">
            </div>

            {{-- Profesional --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Profesional</label>
                <select name="profesional_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-green focus:border-brand-green">
                    <option value="">Todos</option>
                    @foreach($profesionales as $prof)
                        <option value="{{ $prof->id }}" {{ request('profesional_id') == $prof->id ? 'selected' : '' }}>
                            {{ $prof->nombre }} {{ $prof->apellidos }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tipo --}}
            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                <select name="tipo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-green focus:border-brand-green">
                    <option value="">Todos</option>
                    <option value="online" {{ request('tipo') === 'online' ? 'selected' : '' }}>Online</option>
                    <option value="presencial" {{ request('tipo') === 'presencial' ? 'selected' : '' }}>Presencial</option>
                </select>
            </div>

            {{-- Botones --}}
            <div class="flex items-end gap-2 lg:col-span-3">
                <button type="submit" class="btn-primary inline-flex items-center gap-2 h-[32px]">
                    FILTRAR
                </button>
                <a href="{{ route('citas.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm h-[32px] flex items-center justify-center" title="Limpiar filtros">
                    ✕
                </a>
                <span class="text-sm text-gray-500 ml-auto self-center">
                    {{ $citas->total() }} resultado(s)
                </span>
            </div>
        </form>
    </div>

    {{-- TABLA DE CITAS --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase border-b border-gray-200">
                        <th class="py-3 px-6 font-medium">Paciente</th>
                        <th class="py-3 px-6 font-medium">Profesional</th>
                        <th class="py-3 px-6 font-medium">Servicio</th>
                        <th class="py-3 px-6 font-medium">Fecha</th>
                        <th class="py-3 px-6 font-medium text-center">Tipo</th>
                        <th class="py-3 px-6 font-medium text-center">Estado</th>
                        @if(Auth::user()->is_admin || Auth::user()->puede_gestionar)
                            <th class="py-3 px-6 font-medium text-center">Acciones</th>
                        @endif
                        @if(Auth::user()->is_admin || in_array(Auth::user()->rol, ['nutricionista', 'psicólogo', 'médico']))
                            <th class="py-3 px-6 font-medium text-center">Notas</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    
                    @forelse($citas as $cita)
                        <tr class="hover:bg-gray-50 transition">
                            
                           {{-- PACIENTE --}}
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm
                                                {{ Auth::user()->is_admin ? 'bg-blue-100 text-blue-700' : 'bg-gray-200 text-gray-500' }}">
                                        @if(Auth::user()->is_admin)
                                            {{ strtoupper(substr($cita->paciente?->nombre ?? 'P', 0, 1)) }}{{ strtoupper(substr($cita->paciente?->apellidos ?? 'A', 0, 1)) }}
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        @endif
                                    </div>

                                    <div>
                                        @if(Auth::user()->is_admin)
                                            <p class="font-medium text-gray-900">
                                                {{ $cita->paciente?->nombre ?? 'Sin nombre' }} {{ $cita->paciente?->apellidos ?? '' }}
                                            </p>
                                            <p class="text-xs text-gray-500">📧 {{ $cita->paciente?->email ?? '' }}</p>
                                            <p class="text-xs text-gray-500">📞 {{ $cita->paciente?->telefono ?? 'Sin teléfono' }}</p>
                                        @else
                                            <p class="text-xs text-gray-500 font-medium">📧 {{ $cita->paciente?->email ?? '' }}</p>
                                            <p class="text-[10px] text-gray-400 italic">Identidad protegida</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- PROFESIONAL --}}
                            <td class="py-4 px-6 text-gray-700">
                                {{ $cita->profesional?->nombre ?? '—' }} {{ $cita->profesional?->apellidos ?? '' }}
                            </td>

                            {{-- SERVICIO --}}
                            <td class="py-4 px-6 text-gray-700">
                                {{ $cita->servicio?->nombre ?? 'Sin servicio' }}
                            </td>

                            {{-- FECHA --}}
                            <td class="py-4 px-6">
                                <p class="font-medium text-gray-900">
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('H:i') }}h
                                </p>
                            </td>

                            {{-- TIPO --}}
                            <td class="py-4 px-6 text-center">
                                <span class="px-3 py-1 text-xs rounded-full {{ $cita->tipo === 'online' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                    {{ ucfirst($cita->tipo) }}
                                </span>
                            </td>

                            {{-- ESTADO --}}
                            <td class="py-4 px-6 text-center">
                                @if($cita->estado === 'pendiente')
                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 font-medium">⏳ Pendiente</span>
                                @elseif($cita->estado === 'completada')
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">✅ Completada</span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">❌ Cancelada</span>
                                @endif
                            </td>

                           {{-- ACCIONES --}}
                            @if(Auth::user()->is_admin || Auth::user()->puede_gestionar)
                            <td class="py-4 px-6 text-center">
                                @php
                                    $bloqueado = $cita->fecha->gt(now()) && $cita->fecha->lt(now()->addHours(24));
                                @endphp
                                
                                @if($cita->fecha->gt(now()) && $cita->fecha->lt(now()->addHours(24)))
                                    <p class="text-xs text-orange-600 mb-2 text-center font-medium">⚠️ Menos de 24h</p>
                                @endif
                                
                                <div class="flex justify-center gap-2">
                                    @if($cita->estado === 'pendiente')
                                        <form action="{{ route('citas.completar', $cita->id) }}" method="POST" onsubmit="return confirm('¿Marcar como completada?');">
                                            @csrf
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-green-500 hover:bg-green-600 text-white flex items-center justify-center transition {{ $bloqueado ? 'opacity-40 cursor-not-allowed' : '' }}" title="Completar" {{ $bloqueado ? 'disabled' : '' }}>✓</button>
                                        </form>
                                    @endif
                                    <a href="{{ $bloqueado ? '#' : route('citas.edit', $cita->id) }}" class="w-8 h-8 rounded-lg bg-blue-500 hover:bg-blue-600 text-white flex items-center justify-center transition {{ $bloqueado ? 'opacity-40 cursor-not-allowed' : '' }}" title="{{ $bloqueado ? 'No editable' : 'Editar' }}" {{ $bloqueado ? 'onclick="return false;"' : '' }}>✎</a>
                                    <form action="{{ route('citas.destroy', $cita->id) }}" method="POST" onsubmit="return confirm('¿Cancelar esta cita?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-red-500 hover:bg-red-600 text-white flex items-center justify-center transition {{ $bloqueado ? 'opacity-40 cursor-not-allowed' : '' }}" title="{{ $bloqueado ? 'No cancelable' : 'Cancelar' }}" {{ $bloqueado ? 'disabled' : '' }}>🗑️</button>
                                    </form>
                                </div>
                            </td>
                            @endif

                            {{-- NOTAS --}}
                            @if(Auth::user()->is_admin || in_array(Auth::user()->rol, ['nutricionista', 'psicólogo', 'médico']))
                            <td class="py-4 px-6 text-center">
                                <button type="button" onclick="abrirModalNotas({{ $cita->id }}, '{{ $cita->paciente?->email ?? '' }}')" class="w-8 h-8 rounded-lg bg-purple-500 hover:bg-purple-600 text-white flex items-center justify-center transition" title="Ver notas">📝</button>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ Auth::user()->is_admin || Auth::user()->puede_gestionar ? 7 : 6 }}" class="py-12 text-center text-gray-500">📭 No se encontraron citas</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($citas->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">{{ $citas->withQueryString()->links() }}</div>
        @endif
    </div>
</div>

{{-- MODAL DE NOTAS (CORREGIDO) --}}
<div id="modal-notas" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-xl shadow-lg max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        
        {{-- Header --}}
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-lg font-bold text-brand-blue">📝 Notas del Paciente</h3>
            <button type="button" onclick="cerrarModalNotas()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
        </div>
        
        <div class="p-6">
            <p class="text-sm text-gray-600 mb-4">Paciente: <span id="modal-paciente-email" class="font-medium"></span></p>
            
            {{-- Lista de notas --}}
            <div id="lista-notas" class="space-y-3 mb-6 max-h-60 overflow-y-auto">
                <p class="text-gray-500 text-sm">Cargando notas...</p>
            </div>
            
            {{-- Formulario para añadir nota --}}
@if(Auth::user()->rol !== 'paciente')
<form id="form-nueva-nota" class="border-t pt-4">
    @csrf
    <input type="hidden" name="id_cita_FK" id="nota-cita-id">
    
    <textarea name="contenido" id="nota-contenido" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-brand-green focus:border-brand-green" placeholder="Escribe una nota para el equipo..."></textarea>
    
    {{-- Checkbox "Nota privada" --}}
    <div class="mt-3">
        <label class="flex items-start gap-3 cursor-pointer p-2 rounded-lg hover:bg-gray-50 transition">
            <input type="checkbox" name="privada" id="nota-privada" value="1" class="mt-1 w-4 h-4 text-brand-green border-gray-300 rounded focus:ring-brand-green">
            <div>
                <span class="text-sm font-medium text-gray-700">Nota privada</span>
                <p class="text-xs text-gray-500">Solo visible para ti</p>
            </div>
        </label>
    </div>
    
    {{-- Botón guardar --}}
    <div class="flex justify-end mt-4">
        <button type="submit" class="btn-primary px-6 py-2 text-sm">
            Guardar nota
        </button>
    </div>
</form>
@endif
        </div>
    </div>
</div>

<script>
function abrirModalNotas(citaId, email) {
    const modal = document.getElementById('modal-notas');
    document.getElementById('modal-paciente-email').textContent = email;
    document.getElementById('nota-cita-id').value = citaId;
    cargarNotas(citaId);
    
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
}

function cerrarModalNotas() {
    const modal = document.getElementById('modal-notas');
    modal.classList.add('hidden');
    modal.style.display = 'none';
}

function cargarNotas(citaId) {
    const contenedor = document.getElementById('lista-notas');
    contenedor.innerHTML = '<p class="text-gray-500 text-sm">Cargando...</p>';
    
    fetch(`/citas/${citaId}/notas`)
        .then(r => r.json())
        .then(notas => {
            if (!notas || notas.length === 0) {
                contenedor.innerHTML = '<p class="text-gray-400 text-sm italic">Sin notas aún</p>';
                return;
            }
            contenedor.innerHTML = notas.map(nota => `
                <div class="p-3 bg-gray-50 rounded-lg border-l-4 border-brand-green">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Por ${nota.profesional_nombre} · ${nota.fecha}</p>
                            <p class="text-sm text-gray-800">${nota.contenido}</p>
                        </div>
                        ${nota.puede_eliminar ? `<button onclick="eliminarNota(${nota.id})" class="text-red-400 hover:text-red-600 text-xs">🗑️</button>` : ''}
                    </div>
                </div>
            `).join('');
        })
        .catch(err => {
            console.error(err);
            contenedor.innerHTML = '<p class="text-red-500 text-sm">Error al cargar</p>';
        });
}

function eliminarNota(notaId) {
    if (!confirm('¿Eliminar esta nota?')) return;
    fetch(`/notas/${notaId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) cargarNotas(document.getElementById('nota-cita-id').value);
    });
}

// Cerrar modal al hacer clic fuera
document.getElementById('modal-notas')?.addEventListener('click', function(e) {
    if (e.target === this) cerrarModalNotas();
});

// Cerrar con tecla ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('modal-notas');
        if (modal && !modal.classList.contains('hidden')) cerrarModalNotas();
    }
});
// ✅ INTERCEPTAR ENVÍO DEL FORMULARIO DE NOTAS
document.getElementById('form-nueva-nota')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const citaId = document.getElementById('nota-cita-id').value;
    const contenido = document.getElementById('nota-contenido').value;
    const privada = document.getElementById('nota-privada').checked ? 1 : 0;
    
    if (!contenido || contenido.trim().length < 3) {
        alert('⚠️ La nota debe tener al menos 3 caracteres');
        return;
    }
    
    console.log('📤 Guardando nota...', { citaId, contenido, privada });
    
    // ✅ USAR URL RELATIVA en lugar de route()
    fetch('/notas', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            id_cita_FK: citaId,
            contenido: contenido,
            privada: privada
        })
    })
    .then(response => {
        console.log('📥 Status:', response.status);
        if (!response.ok) {
            return response.text().then(text => {
                console.error('❌ Error del servidor:', text);
                throw new Error('Error ' + response.status);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Nota guardada:', data);
        
        // Limpiar formulario
        document.getElementById('nota-contenido').value = '';
        document.getElementById('nota-privada').checked = false;
        
        // Recargar notas
        cargarNotas(citaId);
        
        // Mostrar notificación temporal
        const notificacion = document.createElement('div');
        notificacion.className = 'fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-green-100 border-2 border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg';
        notificacion.textContent = '✅ Nota guardada correctamente';
        document.body.appendChild(notificacion);
        
        setTimeout(() => {
            notificacion.remove();
        }, 2000);
    })
    .catch(error => {
        console.error('❌ Error:', error);
        alert('❌ Error al guardar la nota: ' + error.message);
    });
});
</script>
@endsection