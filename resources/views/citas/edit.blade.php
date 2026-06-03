@extends('layouts.app')

@section('title', 'Editar Cita')

@section('content')
<div class="container mx-auto p-6">
    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('citas.index') }}" class="text-gray-400 hover:text-brand-blue transition p-1 rounded-lg hover:bg-gray-100 flex-shrink-0 self-start">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-3xl font-bold text-brand-blue leading-tight">Editar Cita</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="form-editar-cita" action="{{ route('citas.update', $cita->id) }}" method="POST" onsubmit="return prepararYEnviarEdit(event)">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- COLUMNA IZQUIERDA: DATOS --}}
            <div class="bg-white p-8 rounded-xl shadow-md border border-gray-200">
                <input type="hidden" name="id" value="{{ $cita->id }}">
                
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Paciente</label>
                    <input type="email" value="{{ $cita->paciente->email }}" readonly class="w-full bg-gray-50 border border-gray-300 text-gray-500 px-4 py-2.5 rounded-lg cursor-not-allowed">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Profesional</label>
                    <select name="id_profesional_FK" id="id_profesional_FK" required
                            class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green">
                        @foreach($profesionales as $prof)
                            <option value="{{ $prof->id }}" {{ $prof->id == $cita->id_profesional_FK ? 'selected' : '' }}>
                                {{ $prof->nombre }} {{ $prof->apellidos }} ({{ $prof->rol }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Servicio</label>
                    <input type="text" id="servicio_texto" readonly class="w-full bg-gray-100 border border-gray-300 text-gray-600 px-4 py-2.5 rounded-lg cursor-not-allowed"
                           value="{{ $cita->servicio->nombre ?? 'Sin servicio' }}">
                    <input type="hidden" name="id_servicio_FK" value="{{ $cita->id_servicio_FK }}">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Modalidad</label>
                    <select name="tipo" required class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green">
                        <option value="online" {{ $cita->tipo == 'online' ? 'selected' : '' }}>Online</option>
                        <option value="presencial" {{ $cita->tipo == 'presencial' ? 'selected' : '' }}>Presencial</option>
                    </select>
                </div>

                <input type="hidden" name="fecha" id="fecha_hidden" value="{{ $cita->fecha->format('Y-m-d') }}">
                <input type="hidden" name="hora" id="hora_hidden" value="{{ $cita->fecha->format('H:i') }}">
            </div>

            {{-- COLUMNA DERECHA: CALENDARIO + HORAS --}}
            <div class="bg-white p-8 rounded-xl shadow-md border border-gray-200">
                <div class="flex items-center justify-center gap-2 mb-6 pb-4 border-b border-gray-200">
                    <span class="text-2xl"></span>
                    <h2 class="text-xl font-bold text-brand-blue">Modificar Fecha/Hora</h2>
                </div>

                <div class="flex flex-col items-center gap-6">
                    <div id="calendar" class="flex justify-center"></div>
                    
                    <div id="selector-hora" class="w-full max-w-[260px] bg-gray-50 rounded-xl p-5 border-2 border-brand-green/30 opacity-0 transition-all duration-300" style="display: none;">
                        <label class="block mb-3 text-brand-blue font-semibold text-center text-sm">🕐 Selecciona nueva hora</label>
                        <select name="hora_edit" id="hora" form="form-editar-cita"
                                class="w-full bg-white border-2 border-brand-green/30 text-gray-900 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green font-semibold text-center">
                            <option value="">Cargando...</option>
                        </select>
                        <p id="fecha-seleccionada" class="text-xs text-center text-gray-500 mt-3"></p>
                    </div>
                </div>

                <button type="submit" class="w-full mt-6 btn-primary py-3 rounded-lg font-semibold shadow-md">
                    💾 Guardar Cambios
                </button>
            </div>
        </div>
    </form>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
const profesionales = @json($profesionales);
let flatpickrInstance = null;

// 1. INICIALIZAR AL CARGAR LA PÁGINA
document.addEventListener('DOMContentLoaded', function() {
    const profId = document.getElementById('id_profesional_FK').value;
    const fechaActual = document.getElementById('fecha_hidden').value;
    const horaActual = document.getElementById('hora_hidden').value;

    // Configurar Flatpickr con fecha existente
    flatpickrInstance = flatpickr("#calendar", {
        inline: true,
        dateFormat: "Y-m-d",
        defaultDate: fechaActual, // ✅ FECHA PRESELECCIONADA
        minDate: "today",
        enable: [], // Se llenará dinámicamente
        onChange: function(selectedDates, dateStr) {
            if (selectedDates.length > 0) {
                document.getElementById('fecha_hidden').value = dateStr;
                cargarHorasEdit(dateStr, profId, horaActual);
            }
        },
        locale: {
            firstDayOfWeek: 1,
            weekdays: { shorthand: ['D','L','M','X','J','V','S'], longhand: ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'] },
            months: { shorthand: ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'], longhand: ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] }
        }
    });

    // Cargar días disponibles para el profesional actual
    cargarDiasDisponiblesEdit(profId);

    // Escuchar cambio de profesional
    document.getElementById('id_profesional_FK')?.addEventListener('change', function() {
        cargarDiasDisponiblesEdit(this.value);
        document.getElementById('hora').innerHTML = '<option value="">Selecciona fecha primero</option>';
    });
});

// 2. CARGAR DÍAS DISPONIBLES (Versión Edit)
function cargarDiasDisponiblesEdit(profesionalId) {
    fetch(`/dias-disponibles?id_profesional_FK=${profesionalId}`)
        .then(r => r.json())
        .then(fechas => {
            if (flatpickrInstance) {
                flatpickrInstance.set('enable', fechas); // ✅ SOLO DÍAS VÁLIDOS
                // Forzar actualización visual
                flatpickrInstance.redraw();
            }
        })
        .catch(err => console.error('Error días:', err));
}

// 3. CARGAR HORAS (Versión Edit - CORRIGIDA)
function cargarHorasEdit(fecha, profesionalId, horaSeleccionada = null) {
    const select = document.getElementById('hora');
    const selectorDiv = document.getElementById('selector-hora');
    const fechaTxt = document.getElementById('fecha-seleccionada');
    
    selectorDiv.style.display = 'block';
    setTimeout(() => selectorDiv.classList.remove('opacity-0'), 10);
    
    select.innerHTML = '<option value="">Cargando...</option>';
    
    const fechaObj = new Date(fecha + 'T00:00:00');
    fechaTxt.textContent = fechaObj.toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' });
    
    fetch(`/horas-disponibles?fecha=${fecha}&id_profesional_FK=${profesionalId}`)
        .then(r => r.json())
        .then(horas => {
            select.innerHTML = '<option value="">Selecciona una hora</option>';
            
            if (!horas || horas.length === 0) {
                select.innerHTML = '<option value="">Sin horas disponibles</option>';
            } else {
                horas.forEach(h => {
                    const opt = document.createElement('option');
                    opt.value = h;          // ✅ h es un string "10:00", NO un objeto
                    opt.textContent = h;    // ✅ FIX: Elimina el "undefined"
                    
                    // Preseleccionar hora actual de la cita
                    if (h === horaSeleccionada) {
                        opt.selected = true;
                    }
                    select.appendChild(opt);
                });
            }
        })
        .catch(err => {
            select.innerHTML = '<option value="">Error al cargar</option>';
        });
}

// 4. PREPARAR ENVÍO
function prepararYEnviarEdit(e) {
    const fecha = document.getElementById('fecha_hidden').value;
    const hora = document.getElementById('hora').value;
    
    if (!fecha || !hora) {
        alert('⚠️ Selecciona una fecha y hora válida');
        return false;
    }
    
    // Sincronizar hidden field para el controller
    document.getElementById('hora_hidden').value = hora;
    return true;
}
</script>
@endsection