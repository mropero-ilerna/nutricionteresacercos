@extends('layouts.app')

@section('title', 'Nueva Cita')

@section('content')
<div class="container mx-auto p-6">

    {{-- ✅ MENSAJE DE ÉXITO --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 flex items-center justify-between" role="alert">
            <div class="flex items-center gap-2">
                <span class="text-xl">✅</span>
                <span class="block sm:inline font-bold">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Cerrar</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
            </button>
        </div>
    @endif

    {{-- TÍTULO MEJORADO --}}
    <h1 class="text-3xl font-bold mb-8 text-brand-blue text-center">
        📅 Nueva Cita
    </h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- COLUMNA IZQUIERDA: FORMULARIO MEJORADO --}}
        <div class="bg-white p-8 rounded-xl shadow-md border border-gray-200">
            {{-- ✅ AÑADIDO ID AL FORMULARIO PARA ENLAZAR EL SELECT EXTERNO --}}
            <form id="form-cita" action="{{ route('citas.store') }}" method="POST" onsubmit="return prepararYEnviar(event)">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Email del paciente <span class="text-red-500">*</span>
                    </label>
                    <input type="email"
                           name="email_usuario"
                           id="email_usuario"
                           class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition duration-200"
                           placeholder="ejemplo@correo.com"
                           required>
                </div>

                {{-- DATOS DEL PACIENTE --}}
                <div id="datos-nuevo-usuario" class="mb-5 opacity-0 pointer-events-none transition-all duration-300" style="display: none;">
                    <p class="text-sm text-brand-blue mb-3 font-semibold flex items-center gap-1">
                        <span>✨</span> Paciente nuevo → Se creará automáticamente
                    </p>
                    <input type="text" name="nombre" placeholder="Nombre"
                           class="w-full mb-3 bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green transition duration-200">
                    <input type="text" name="apellidos" placeholder="Apellidos"
                           class="w-full mb-3 bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green transition duration-200">
                    <input type="text" name="telefono" placeholder="Teléfono"
                           class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green transition duration-200">
                </div>

                {{-- PROFESIONAL --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Profesional <span class="text-red-500">*</span>
                    </label>
                    <select name="id_profesional_FK" id="id_profesional_FK"
                            class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition duration-200"
                            onchange="actualizarServicio(this.value)">
                        @foreach($profesionales as $profesional)
                            <option value="{{ $profesional->id }}">
                                {{ $profesional->nombre_completo }} ({{ $profesional->rol }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- SERVICIO (AUTOMÁTICO) --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        🔒 Servicio
                    </label>
                    <input type="text" id="servicio_texto" readonly
                           class="w-full bg-gray-100 border border-gray-300 text-gray-600 px-4 py-2.5 rounded-lg cursor-not-allowed">
                    <input type="hidden" name="id_servicio_FK" id="id_servicio">
                </div>

                {{-- TIPO DE SESIÓN --}}
                <div class="mb-5 bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="block text-sm font-semibold text-brand-blue mb-2">
                        📋 Tipo de Sesión <span class="text-red-500">*</span>
                    </label>
                    <select name="id_tipo_sesion_FK" id="tipo_sesion" required
                            class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition duration-200"
                            onchange="mostrarInfoSesion()">
                        <option value="">Selecciona una sesión</option>
                        @foreach($tiposSesion as $tipo)
                            <option value="{{ $tipo->id }}" 
                                    data-duracion="{{ $tipo->duracion_minutos }}"
                                    data-desc="{{ $tipo->descripcion }}">
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                    
                    {{-- Info dinámica --}}
                    <div id="info-sesion" class="mt-3 p-3 rounded-lg opacity-0 pointer-events-none transition-all duration-300" style="display: none;">
                        <p class="text-sm font-semibold mb-1 text-green-800">⏱️ Duración: <span id="duracion-txt">—</span></p>
                        <p class="text-xs text-gray-600" id="desc-txt"></p>
                    </div>
                </div>

                {{-- FECHA (OCULTO) --}}
                <input type="hidden" name="fecha" id="fecha_hidden">

                {{-- MODALIDAD --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Modalidad
                    </label>
                    <select name="tipo" id="tipo"
                            class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition duration-200">
                        <option value="online">Online</option>
                        <option value="presencial">Presencial</option>
                    </select>
                </div>

                {{-- BOTÓN MEJORADO --}}
                <button type="submit" id="btn-guardar" class="w-full sm:w-auto px-8 btn-primary py-3.5 rounded-lg font-semibold shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                    <span>💾</span> Guardar Cita
                </button>
            </form>
        </div>

        {{-- COLUMNA DERECHA: CALENDARIO + SELECTOR DE HORA (RECUPERADO AQUÍ) --}}
        <div class="bg-white p-8 rounded-xl shadow-md border border-gray-200">
            
            {{-- TÍTULO MEJORADO --}}
            <div class="flex items-center justify-center gap-2 mb-6 pb-4 border-b border-gray-200">
                <span class="text-2xl"></span>
                <h2 class="text-xl font-bold text-brand-blue">Disponibilidad</h2>
            </div>
            
            {{-- Contenedor flexible --}}
            <div class="flex flex-col md:flex-row items-center justify-center gap-6 md:gap-8">
                
                {{-- CALENDARIO --}}
                <div id="calendar" class="flex justify-center flex-shrink-0"></div>
                
                {{-- ✅ SELECTOR DE HORA (VUELVE AQUÍ PERO ENLAZADO AL FORMULARIO) --}}
                <div id="selector-hora" class="w-full md:w-auto bg-gray-50 rounded-xl p-5 border-2 border-brand-green/30 shadow-lg flex-shrink-0 transition-all duration-300 transform scale-100 opacity-0 pointer-events-none" style="display: none;">
                    <label class="block mb-3 text-brand-blue font-semibold text-center text-sm flex items-center justify-center gap-1">
                        <span>🕐</span> Selecciona una hora
                    </label>
                    {{-- ✅ ATRIBUTO 'form' ENLAZA ESTE SELECT CON EL FORMULARIO DE LA IZQUIERDA --}}
                    <select name="hora" id="hora" form="form-cita"
                            class="w-full bg-white border-2 border-brand-green/30 text-gray-900 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green font-semibold text-center transition duration-200">
                        <option value="">Cargando...</option>
                    </select>
                    <p id="fecha-seleccionada" class="text-xs text-center text-gray-500 mt-3 font-medium"></p>
                </div>
                
            </div>

            {{-- Pie informativo mejorado --}}
            <div class="mt-6 bg-amber-50 border border-amber-200 rounded-lg p-3 text-center text-sm text-amber-800">
                💡 Solo se habilitan días con huecos libres según el horario
            </div>
        </div>

    </div>
</div>

{{-- Flatpickr CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

{{-- Estilos personalizados --}}
<style>
    /* Flatpickr tema */
    .flatpickr-calendar { background: white; box-shadow: none; border-radius: 8px; }
    .flatpickr-months .flatpickr-month { background: white; color: #25548C; fill: #25548C; }
    .flatpickr-day { color: #2C3E50; }
    .flatpickr-day.selected { background: #F9A875; border-color: #F9A875; color: white; }
    .flatpickr-day.today { border-color: #A7D7C5; color: #25548C; font-weight: bold; }
    .flatpickr-day:hover { background: #F5F5F5; }
    .flatpickr-day.flatpickr-disabled { color: #D1D5DB; }

    /* Grid responsive */
    .grid.grid-cols-1.lg\:grid-cols-2 { grid-template-columns: 1fr; }
    @media (min-width: 1024px) {
        .grid.grid-cols-1.lg\:grid-cols-2 { grid-template-columns: 1fr auto; }
    }

    /* Selector de hora */
    #selector-hora { min-width: 220px; max-width: 260px; }

    /* Móvil */
    @media (max-width: 768px) {
        #selector-hora { width: 100%; max-width: 100%; margin-top: 1rem; }
    }
</style>

<script>
const profesionales = @json($profesionales);
let flatpickrInstance = null;
let horaListenerConfigured = false;

/* EMAIL CHECK */
document.getElementById('email_usuario')?.addEventListener('input', function () {
    const email = this.value.trim();
    if (!email) return;
    fetch(`/usuarios/check-email?email=${encodeURIComponent(email)}`)
        .then(res => res.json())
        .then(data => {
            const div = document.getElementById('datos-nuevo-usuario');
            if (data.exists) {
                div.style.display = 'none';
            } else {
                div.style.display = 'block';
                setTimeout(() => div.classList.remove('opacity-0', 'pointer-events-none'), 10);
            }
        });
});

/* ACTUALIZAR SERVICIO */
function actualizarServicio(profesionalId) {
    const prof = profesionales.find(p => p.id == profesionalId);
    const txt = document.getElementById('servicio_texto');
    const hidden = document.getElementById('id_servicio');
    
    if (prof?.servicio) {
        txt.value = prof.servicio.nombre;
        hidden.value = prof.servicio.id;
    } else {
        txt.value = 'Sin servicio asignado';
        hidden.value = '';
    }
}

/* INFO DE SESIÓN */
function mostrarInfoSesion() {
    const select = document.getElementById('tipo_sesion');
    const option = select?.options[select.selectedIndex];
    const infoBox = document.getElementById('info-sesion');
    
    if (option?.value) {
        document.getElementById('duracion-txt').textContent = option.dataset.duracion + ' minutos';
        document.getElementById('desc-txt').textContent = option.dataset.desc;
        infoBox.style.display = 'block';
        setTimeout(() => infoBox.classList.remove('opacity-0', 'pointer-events-none'), 10);
    } else {
        infoBox.classList.add('opacity-0', 'pointer-events-none');
        setTimeout(() => infoBox.style.display = 'none', 300);
    }
}

/* CARGAR DÍAS DISPONIBLES */
function cargarDiasDisponibles(profesionalId) {
    fetch(`/dias-disponibles?id_profesional_FK=${profesionalId}`)
        .then(r => r.json())
        .then(fechas => {
            if (flatpickrInstance) {
                flatpickrInstance.set('enable', fechas);
                flatpickrInstance.clear();
                document.getElementById('fecha_hidden').value = '';
                const selectorDiv = document.getElementById('selector-hora');
                if (selectorDiv) {
                    selectorDiv.classList.add('opacity-0', 'pointer-events-none');
                    setTimeout(() => selectorDiv.style.display = 'none', 300);
                }
            }
        })
        .catch(err => {
            console.error('Error cargando días:', err);
            if (flatpickrInstance) flatpickrInstance.set('enable', []);
        });
}

/* CARGAR HORAS DISPONIBLES */
function cargarHoras() {
    const fecha = document.getElementById('fecha_hidden').value;
    const profesionalId = document.getElementById('id_profesional_FK').value;
    const select = document.getElementById('hora');
    const selectorDiv = document.getElementById('selector-hora');
    const fechaTxt = document.getElementById('fecha-seleccionada');
    const btnGuardar = document.getElementById('btn-guardar');
    
    if (!fecha || !profesionalId) {
        if (selectorDiv) {
            selectorDiv.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => selectorDiv.style.display = 'none', 300);
        }
        if (btnGuardar) {
            btnGuardar.disabled = true; 
            btnGuardar.classList.add('opacity-50', 'cursor-not-allowed');
        }
        return;
    }
    
    if (selectorDiv) {
        selectorDiv.style.display = 'block';
        setTimeout(() => selectorDiv.classList.remove('opacity-0', 'pointer-events-none'), 10);
    }
    
    select.innerHTML = '<option value="">Cargando...</option>';
    select.disabled = true;
    if (btnGuardar) {
        btnGuardar.disabled = true; 
        btnGuardar.classList.add('opacity-50', 'cursor-not-allowed');
    }
    
    const fechaObj = new Date(fecha + 'T00:00:00');
    if (fechaTxt) {
        fechaTxt.textContent = fechaObj.toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' });
    }
    
    fetch(`/horas-disponibles?fecha=${fecha}&id_profesional_FK=${profesionalId}`)
        .then(r => r.json())
        .then(horas => {
            select.innerHTML = '<option value="">Selecciona una hora</option>';
            
            if (!horas || horas.length === 0) {
                select.innerHTML = '<option value="">Sin horas disponibles</option>';
                if (btnGuardar) btnGuardar.disabled = true;
            } else {
                horas.forEach(hora => {
                    const opt = document.createElement('option');
                    opt.value = hora;
                    opt.textContent = hora;
                    select.appendChild(opt);
                });
                if (btnGuardar) {
                    btnGuardar.disabled = false; 
                    btnGuardar.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
            select.disabled = false;
        })
        .catch(err => {
            console.error('Error cargando horas:', err);
            select.innerHTML = '<option value="">Error al cargar</option>';
            select.disabled = false;
            if (btnGuardar) btnGuardar.disabled = true;
        });
}

/* INICIALIZAR CALENDARIO */
function initCalendar() {
    flatpickrInstance = flatpickr("#calendar", {
        inline: true,
        dateFormat: "Y-m-d",
        minDate: new Date(Date.now() + 24 * 60 * 60 * 1000),
        disable: [],
        enable: [],
        onChange: function(selectedDates, dateStr) {
            if (selectedDates.length > 0) {
                document.getElementById('fecha_hidden').value = dateStr;
                cargarHoras();
            }
        },
        locale: {
            firstDayOfWeek: 1,
            weekdays: { shorthand: ['D', 'L', 'M', 'X', 'J', 'V', 'S'], longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'] },
            months: { shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'], longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'] }
        }
    });
}

/* ✅ PREPARAR Y ENVIAR CON AJAX */
function prepararYEnviar(e) {
    e.preventDefault();
    
    const horaSelect = document.getElementById('hora');
    const fechaHidden = document.getElementById('fecha_hidden');
    const form = document.getElementById('form-cita');
    
    console.log('🚀 Preparando envío...');
    
    // Validar
    if (!fechaHidden?.value) {
        alert('⚠️ Por favor, selecciona una fecha');
        return false;
    }
    
    if (!horaSelect?.value) {
        alert('⚠️ Por favor, selecciona una hora');
        return false;
    }
    
    // Habilitar el select
    horaSelect.disabled = false;
    
    // Recoger datos del formulario
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    console.log('📤 Enviando datos:', data);
    
    // Enviar por AJAX
    fetch('/citas', {  // ← URL relativa sin dominio
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('📥 Status:', response.status);
        if (!response.ok) {
            return response.json().then(err => { throw err; });
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Respuesta:', data);
        
        // Mostrar notificación
        const notificacion = document.createElement('div');
        notificacion.className = 'fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-green-100 border-2 border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg flex items-center gap-2';
        notificacion.innerHTML = '<span>✅</span><span class="font-semibold">' + (data.message || 'Cita creada correctamente') + '</span>';
        document.body.appendChild(notificacion);
        
        // Redirigir después de 1.5 segundos
        setTimeout(() => {
            window.location.href = '{{ route("citas.index") }}';
        }, 1500);
    })
    .catch(error => {
        console.error('❌ Error:', error);
        alert('❌ Error: ' + (error.message || 'No se pudo crear la cita'));
    });
    
    return false;
}

/* ✅ CONFIGURAR LISTENER DE HORA */
function setupHoraListener() {
    if (horaListenerConfigured) return;
    
    const horaSelect = document.getElementById('hora');
    const btnGuardar = document.getElementById('btn-guardar');
    
    if (!horaSelect) return;
    
    horaSelect.addEventListener('change', function() {
        const val = this.value;
        console.log(' Hora seleccionada:', val);
        
        if (btnGuardar) {
            btnGuardar.disabled = !val;
            if (val) {
                btnGuardar.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                btnGuardar.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }
    });
    
    horaListenerConfigured = true;
}

/* ✅ INICIALIZACIÓN */
document.addEventListener('DOMContentLoaded', function() {
    const profesionalId = document.getElementById('id_profesional_FK')?.value;
    
    if (profesionalId) {
        actualizarServicio(profesionalId);
        cargarDiasDisponibles(profesionalId);
    }
    
    initCalendar();
    setTimeout(setupHoraListener, 200);
    
    document.getElementById('id_profesional_FK')?.addEventListener('change', function () {
        actualizarServicio(this.value);
        cargarDiasDisponibles(this.value);
    });
});
</script>

@endsection