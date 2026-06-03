@extends('layouts.app')

@section('title', 'Historial de Citas')

@section('content')
<div class="container mx-auto p-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">📁 Historial de Citas</h1>
            <p class="text-gray-600 mt-1">Citas completadas y archivadas</p>
        </div>
        <a href="{{ route('citas.index') }}" class="btn-secondary inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Volver a Citas
        </a>
    </div>

    {{-- FILTROS --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 mb-6">
        <form method="GET" action="{{ route('citas.historial') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            
            {{-- Fecha desde --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Desde</label>
                <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>

            {{-- Fecha hasta --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hasta</label>
                <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>

            {{-- Tipo --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                <select name="tipo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">Todos</option>
                    <option value="online" {{ request('tipo') === 'online' ? 'selected' : '' }}>Online</option>
                    <option value="presencial" {{ request('tipo') === 'presencial' ? 'selected' : '' }}>Presencial</option>
                </select>
            </div>

            {{-- Profesional (solo admin) --}}
            @if(Auth::user()->is_admin)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Profesional</label>
                <select name="profesional_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">Todos</option>
                    @foreach($profesionales ?? collect() as $prof)
                        <option value="{{ $prof->id }}" {{ request('profesional_id') == $prof->id ? 'selected' : '' }}>
                            {{ $prof->nombre }} {{ $prof->apellidos }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

                        {{-- Botones --}}
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary inline-flex items-center gap-2 h-[32px]">
                    FILTRAR
                </button>
                <a href="{{ route('citas.historial') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm h-[32px] flex items-center justify-center" title="Limpiar filtros">
                    ✕
                </a>
            </div>
        </form>
    </div>

    {{-- TABLA DE CITAS --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        
        {{-- Header --}}
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">
                Citas Completadas ({{ $citas->total() ?? $citas->count() }})
            </h2>
            @if($citas instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <span class="text-sm text-gray-500">
                    Página {{ $citas->currentPage() }} de {{ $citas->lastPage() }}
                </span>
            @endif
        </div>

        {{-- Contenido --}}
        <div class="overflow-x-auto">
            @if($citas->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-sm text-gray-500 border-b border-gray-200 bg-gray-50">
                            <th class="px-6 py-3 font-medium">Fecha</th>
                            @if(Auth::user()->rol === 'paciente')
                                <th class="px-6 py-3 font-medium">Profesional</th>
                            @else
                                <th class="px-6 py-3 font-medium">Paciente</th>
                            @endif
                            <th class="px-6 py-3 font-medium">Servicio</th>
                            <th class="px-6 py-3 font-medium">Tipo</th>
                            <th class="px-6 py-3 font-medium">Estado</th>
                            <th class="px-6 py-3 font-medium text-center">Notas</th> 
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($citas as $cita)
                            <tr class="hover:bg-gray-50 transition">
                                {{-- 1. FECHA --}}
                                <td class="px-6 py-4">
                                    <div class="text-gray-900 font-medium">
                                        {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ \Carbon\Carbon::parse($cita->fecha)->format('H:i') }}h
                                    </div>
                                </td>

                                {{-- 2. PACIENTE/PROFESIONAL --}}
                                @if(Auth::user()->rol === 'paciente')
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $cita->profesional->nombre ?? '—' }} {{ $cita->profesional->apellidos ?? '' }}
                                    </td>
                                @else
                                    <td class="px-6 py-4">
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
                                @endif

                                {{-- 3. SERVICIO --}}
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $cita->servicio->nombre ?? 'Sin servicio' }}
                                </td>

                                {{-- 4. TIPO --}}
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs rounded-full {{ $cita->tipo === 'online' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                        {{ ucfirst($cita->tipo) }}
                                    </span>
                                </td>

                                {{-- 5. ESTADO --}}
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">
                                        ✓ Completada
                                    </span>
                                </td>

                                {{-- 6. NOTAS --}}
                                <td class="px-6 py-4 text-center">
                                    <button type="button" 
                                            onclick="verNotasHistorial({{ $cita->id }})"
                                            class="text-purple-600 hover:text-purple-800 font-medium text-sm"
                                            title="Ver notas">
                                        📝 Ver notas
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                {{-- Sin resultados --}}
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <p class="text-gray-600 mb-2">No hay citas completadas</p>
                    <p class="text-sm text-gray-500">
                        @if(request()->hasAny(['fecha_desde', 'fecha_hasta', 'tipo', 'profesional_id']))
                            Intenta limpiar los filtros
                        @else
                            Las citas aparecerán aquí una vez que se marquen como completadas
                        @endif
                    </p>
                    @if(request()->hasAny(['fecha_desde', 'fecha_hasta', 'tipo', 'profesional_id']))
                        <a href="{{ route('citas.historial') }}" class="mt-4 inline-block text-green-600 hover:text-green-700 font-medium">
                            Limpiar filtros
                        </a>
                    @endif
                </div>
            @endif
        </div>

        {{-- PAGINACIÓN --}}
        @if(isset($citas) && $citas instanceof \Illuminate\Pagination\LengthAwarePaginator && $citas->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $citas->withQueryString()->links('pagination.custom') }}
            </div>
        @endif
    </div>

</div>

{{-- SCRIPTS DE NOTAS --}}
<script>
function verNotasHistorial(citaId) {
    console.log('Abriendo notas para cita:', citaId);
    
    const modal = document.getElementById('modal-notas-historial');
    const contenido = document.getElementById('contenido-notas-historial');
    
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
    contenido.innerHTML = '<p class="text-gray-500 text-center">Cargando notas...</p>';
    
    fetch(`/citas/${citaId}/notas`)
        .then(response => response.json())
        .then(notas => {
            console.log('Notas cargadas:', notas);
            
            if (!notas || notas.length === 0) {
                contenido.innerHTML = `
                    <div class="text-center py-8 text-gray-500">
                        <p class="text-lg">Sin notas registradas</p>
                    </div>
                `;
            } else {
                let html = '<div class="space-y-4">';
                notas.forEach(nota => {
                    const profesional = nota.profesional_nombre || 'Desconocido';
                    const fecha = nota.fecha || '';
                    const texto = nota.contenido || '';
                    const esPrivada = nota.privada || false;
                    
                    html += `
                        <div class="p-4 rounded-lg border ${esPrivada ? 'bg-purple-50 border-purple-200' : 'bg-gray-50 border-gray-200'}">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-semibold text-gray-900">👤 ${profesional}</span>
                                <span class="text-xs text-gray-500">${fecha}</span>
                            </div>
                            <p class="text-gray-700">${texto}</p>
                        </div>
                    `;
                });
                html += '</div>';
                contenido.innerHTML = html;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            contenido.innerHTML = '<p class="text-red-500 text-center">Error al cargar las notas</p>';
        });
}

function cerrarModalNotasHistorial() {
    console.log('Cerrando modal');
    const modal = document.getElementById('modal-notas-historial');
    modal.classList.add('hidden');
    modal.style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('modal-notas-historial');
        if (modal && !modal.classList.contains('hidden')) {
            cerrarModalNotasHistorial();
        }
    }
});

document.getElementById('modal-notas-historial')?.addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarModalNotasHistorial();
    }
});

document.querySelector('#modal-notas-historial .bg-white')?.addEventListener('click', function(e) {
    e.stopPropagation();
});
</script>

{{-- MODAL DE NOTAS --}}
<div id="modal-notas-historial" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 max-h-[80vh] overflow-hidden" onclick="event.stopPropagation()">
        
        {{-- Header --}}
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-brand-blue flex items-center gap-2">
                📄 Notas del Paciente
            </h3>
            <button type="button" onclick="cerrarModalNotasHistorial()" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Contenido --}}
        <div class="p-6 overflow-y-auto max-h-[60vh]" id="contenido-notas-historial">
            <p class="text-gray-500 text-center">Cargando notas...</p>
        </div>

        {{-- Footer --}}
        <div class="p-4 border-t border-gray-200 bg-gray-50 text-right">
            <button type="button" onclick="cerrarModalNotasHistorial()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-lg transition">
                Cerrar
            </button>
        </div>
    </div>
</div>

@endsection