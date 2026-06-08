<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ReservasNutrición')</title>
    
    <!-- Fonts: Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body, h1, h2, h3, h4, h5, h6, p, span, a, button, input, select, textarea {
            font-family: 'Nunito', sans-serif !important;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 0.5rem;
            min-width: 12rem;
            background: white;
            border: 1px solid #E0E0E0;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            z-index: 50;
            animation: fadeIn 0.2s ease;
        }
        .dropdown-menu.show { display: block; }
        .dropdown-menu a {
            display: block;
            padding: 0.625rem 1rem;
            color: #4A5568;
            text-decoration: none;
            transition: background 0.2s;
        }
        .dropdown-menu a:hover { background: #F5F5F5; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ============================================
           📱 MÓVIL PROFESIONAL (hasta 640px)
           ============================================ */
        @media (max-width: 640px) {
            /* Contenedores con margen lateral */
            .max-w-7xl, .max-w-5xl, .container {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            /* Títulos centrados */
            h1, h2 { text-align: center !important; margin-bottom: 1.5rem !important; }
            h1 { font-size: 1.625rem !important; }
            h2 { font-size: 1.375rem !important; }

            /* Navbar móvil: logo centrado */
            nav .flex.items-center.gap-2 {
                justify-content: center;
                margin: 0 auto;
            }
            @media (max-width: 380px) {
                nav .text-brand-blue { display: none; }
            }

            /* Menú hamburguesa centrado */
            #mobile-menu {
                background: white;
                border-top: 1px solid #e5e7eb;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            }
            #mobile-menu a {
                text-align: center;
                padding: 1rem;
                font-size: 1.1rem;
                border-bottom: 1px solid #f3f4f6;
            }
            #mobile-menu .uppercase {
                text-align: center;
                color: #9ca3af;
                font-size: 0.75rem;
                margin-top: 1rem;
            }

            /* Tarjetas dashboard: apiladas en móvil */
            .bg-white.rounded-lg, .bg-white.rounded-xl, .bg-white.p-6 {
                margin-bottom: 1rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #f3f4f6;
            }
            .grid-cols-1.md\:grid-cols-3, .grid-cols-3 {
                grid-template-columns: 1fr !important;
                gap: 1rem;
            }

            /* Tablas con scroll */
            .overflow-x-auto {
                border-radius: 0.5rem;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                background: white;
                margin-bottom: 1rem;
            }
            table { min-width: 600px; }

            /* Footer centrado */
            footer { padding: 2rem 1rem; }
            footer .text-center { text-align: center !important; }
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- Navegación -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-brand-green rounded flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold">NTC</span>
                    </div>
                    <span class="font-bold text-xl text-brand-blue hidden sm:block">NutriciónTeresaCercos</span>
                </div>

                <!-- Hamburguesa (Móvil) -->
                <button onclick="toggleMobileMenu()" class="sm:hidden p-2 rounded-md text-gray-600 hover:text-brand-blue focus:outline-none ml-auto" aria-label="Menú">
                    <svg id="hamburger-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <!-- Menú Desktop -->
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8 sm:items-center">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'border-brand-green text-brand-blue' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">🏠 Panel</a>
                    
                    <div class="relative" id="dropdown-citas">
                        <button onclick="toggleDropdown('citas')" class="{{ request()->routeIs('citas.*') ? 'border-brand-green text-brand-blue' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium cursor-pointer focus:outline-none">
                            📅 Citas <svg class="ml-1 h-4 w-4 transition-transform" id="arrow-citas" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="dropdown-menu" id="menu-citas">
                            <a href="{{ route('citas.index') }}">📋 Ver citas</a>
                            <a href="{{ route('citas.historial') }}">📁 Historial</a>
                            @if(Auth::user()->is_admin || Auth::user()->puede_gestionar)
                                <a href="{{ route('citas.create') }}">➕ Nueva cita</a>
                            @endif
                        </div>
                    </div>

                    @if(Auth::user()->is_admin)
                    <div class="relative" id="dropdown-admin">
                        <button onclick="toggleDropdown('admin')" class="{{ request()->routeIs('admin.*') ? 'border-brand-green text-brand-blue' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium cursor-pointer focus:outline-none">
                            ⚙️ Admin <svg class="ml-1 h-4 w-4 transition-transform" id="arrow-admin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="dropdown-menu" id="menu-admin">
                            <a href="{{ route('admin.permisos') }}">👥 Profesionales</a>
                            <a href="{{ route('profesionales.create') }}">➕ Nuevo Profesional</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="{{ route('admin.roles.index') }}">🛡️ Gestión de Roles</a>
                            <a href="{{ route('admin.tipos-sesion.index') }}">🧩 Tipos de Sesión</a>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center gap-3 ml-4 pl-4 border-l border-gray-200">
                        <div class="flex flex-col items-end">
                            <span class="text-sm font-medium text-gray-700">{{ Auth::user()->nombre }}</span>
                            <span class="text-xs text-gray-500 capitalize">{{ Auth::user()->rol }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Salir</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menú Móvil -->
        <div id="mobile-menu" class="hidden sm:hidden bg-white">
            <div class="px-4 py-2 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-brand-blue text-center">🏠 Panel de Control</a>
                <a href="{{ route('citas.index') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-brand-blue text-center">📋 Ver citas</a>
                <a href="{{ route('citas.historial') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-brand-blue text-center">📁 Historial</a>
                
                @if(Auth::user()->is_admin)
                    <div class="pt-4 mt-2 border-t border-gray-200">
                        <p class="px-3 py-1 text-xs font-semibold text-gray-400 uppercase text-center mb-2">Administración</p>
                        <a href="{{ route('admin.permisos') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 text-center">👥 Profesionales</a>
                        <a href="{{ route('profesionales.create') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 text-center">➕ Nuevo Profesional</a>
                        <a href="{{ route('admin.roles.index') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 text-center">🛡️ Gestión de Roles</a>
                        <a href="{{ route('admin.tipos-sesion.index') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 text-center">🧩 Tipos de Sesión</a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="flex-grow">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-center">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-center">{{ session('error') }}</div>
            @endif
            {{-- ✅ NOTIFICACIÓN DINÁMICA --}}
        <div id="notificacion-dinamica" class="hidden fixed top-20 left-1/2 transform -translate-x-1/2 z-50 transition-all duration-300">
            <div class="bg-green-100 border-2 border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg flex items-center gap-2">
                <span class="text-xl">✅</span>
                <span id="notificacion-texto" class="font-semibold"></span>
            </div>
        </div>
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-6">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} <span class="font-bold text-brand-blue">NutriciónTeresaCercos</span>. Todos los derechos reservados.</p>
            <p class="mt-1 text-xs">Plataforma de gestión interna para profesionales de la salud.</p>
        </div>
    </footer>

    {{-- MODAL DE HORARIOS --}}
    <div id="modal-horario" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-xl font-bold text-brand-blue flex items-center gap-2">🕐 Configurar Horario</h3>
                <button type="button" onclick="cerrarModalHorario()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
            </div>
            
            <form id="form-horario" method="POST" action="{{ route('admin.horarios.store') }}" class="p-6">
                @csrf
                <input type="hidden" name="id_profesional_FK" id="horario-profesional-id">
                <p class="text-sm text-gray-600 mb-4 text-center">Profesional: <span id="horario-profesional-nombre" class="font-semibold"></span></p>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Día</th>
                                <th class="px-4 py-3 text-left">Hora Inicio</th>
                                <th class="px-4 py-3 text-left">Hora Fin</th>
                                <th class="px-4 py-3 text-center">Activo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100" id="horarios-body"></tbody>
                    </table>
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="cerrarModalHorario()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</button>
                    <button type="submit" class="btn-primary px-6 py-2">💾 Guardar Horario</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript Unificado -->
    <script>
        let activeDropdown = null;
        function toggleDropdown(name) {
            const menu = document.getElementById('menu-' + name);
            const arrow = document.getElementById('arrow-' + name);
            if (activeDropdown && activeDropdown !== name) {
                document.getElementById('menu-' + activeDropdown).classList.remove('show');
                document.getElementById('arrow-' + activeDropdown).style.transform = 'rotate(0deg)';
            }
            if (menu.classList.contains('show')) {
                menu.classList.remove('show');
                arrow.style.transform = 'rotate(0deg)';
                activeDropdown = null;
            } else {
                menu.classList.add('show');
                arrow.style.transform = 'rotate(180deg)';
                activeDropdown = name;
            }
        }
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const hamburger = document.getElementById('hamburger-icon');
            const close = document.getElementById('close-icon');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                hamburger.classList.add('hidden');
                close.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
                hamburger.classList.remove('hidden');
                close.classList.add('hidden');
            }
        }
        document.addEventListener('click', function(event) {
            const dropdowns = ['citas', 'admin'];
            let clickedInside = false;
            dropdowns.forEach(name => {
                const dropdown = document.getElementById('dropdown-' + name);
                if (dropdown && dropdown.contains(event.target)) clickedInside = true;
            });
            const mobileBtn = event.target.closest('button[onclick*="toggleMobileMenu"]');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu && !mobileMenu.contains(event.target) && !mobileBtn) {
                mobileMenu.classList.add('hidden');
                document.getElementById('hamburger-icon').classList.remove('hidden');
                document.getElementById('close-icon').classList.add('hidden');
            }
            if (!clickedInside && activeDropdown) {
                dropdowns.forEach(name => {
                    document.getElementById('menu-' + name).classList.remove('show');
                    document.getElementById('arrow-' + name).style.transform = 'rotate(0deg)';
                });
                activeDropdown = null;
            }
        });
        document.querySelectorAll('.dropdown-menu').forEach(menu => { menu.addEventListener('click', e => e.stopPropagation()); });

        const diasSemana = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
        const diasLabel = {'lunes': 'Lunes', 'martes': 'Martes', 'miercoles': 'Miércoles', 'jueves': 'Jueves', 'viernes': 'Viernes', 'sabado': 'Sábado', 'domingo': 'Domingo'};
        
        function abrirModalHorario(profesionalId, nombre) {
            document.getElementById('horario-profesional-id').value = profesionalId;
            document.getElementById('horario-profesional-nombre').textContent = nombre;
            cargarHorarios(profesionalId);
            const modal = document.getElementById('modal-horario');
            modal.classList.remove('hidden');
            modal.style.display = 'flex';
        }
        function cerrarModalHorario() {
            const modal = document.getElementById('modal-horario');
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }
        function cargarHorarios(profesionalId) {
            fetch(`/admin/horarios/${profesionalId}`)
                .then(r => r.json())
                .then(horarios => {
                    const tbody = document.getElementById('horarios-body');
                    tbody.innerHTML = '';
                    diasSemana.forEach(dia => {
                        const horario = horarios.find(h => h.dia_semana === dia);
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-gray-50';
                        const formatTime = (time) => { if (!time) return ''; return time.toString().substring(0, 5); };
                        const horaInicio = horario ? formatTime(horario.hora_inicio) : '';
                        const horaFin = horario ? formatTime(horario.hora_fin) : '';
                        const activo = horario ? horario.activo : false;
                        row.innerHTML = `
                            <td class="px-4 py-3 font-medium text-gray-900">${diasLabel[dia]}</td>
                            <td class="px-4 py-3"><input type="time" name="horarios[${dia}][hora_inicio]" value="${horaInicio}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"></td>
                            <td class="px-4 py-3"><input type="time" name="horarios[${dia}][hora_fin]" value="${horaFin}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"></td>
                            <td class="px-4 py-3 text-center"><input type="checkbox" name="horarios[${dia}][activo]" value="1" ${activo ? 'checked' : ''} class="w-4 h-4 text-brand-green rounded"></td>
                            <input type="hidden" name="horarios[${dia}][dia_semana]" value="${dia}">
                        `;
                        tbody.appendChild(row);
                    });
                })
                .catch(err => { console.error('Error cargando horarios:', err); alert('Error al cargar los horarios'); });
        }
        // ✅ INTERCEPTAR ENVÍO DEL FORMULARIO
const formHorario = document.getElementById('form-horario');
if (formHorario) {
    console.log('✅ Formulario de horarios encontrado');
    
    formHorario.addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('🚫 Previniendo envío tradicional');
        
        const profesionalId = document.getElementById('horario-profesional-id').value;
        const horariosData = {};
        
        // Capturar datos
        diasSemana.forEach(dia => {
            const horaInicioInput = document.querySelector(`input[name="horarios[${dia}][hora_inicio]"]`);
            const horaFinInput = document.querySelector(`input[name="horarios[${dia}][hora_fin]"]`);
            const activoInput = document.querySelector(`input[name="horarios[${dia}][activo]"]`);
            
            const horaInicio = horaInicioInput ? horaInicioInput.value : null;
            const horaFin = horaFinInput ? horaFinInput.value : null;
            const activo = activoInput ? activoInput.checked : false;
            
            if (horaInicio || horaFin) {
                horariosData[dia] = {
                    hora_inicio: horaInicio,
                    hora_fin: horaFin,
                    activo: activo ? 1 : 0
                };
            }
        });
        
        console.log('📤 Enviando datos:', { id_profesional_FK: profesionalId, horarios: horariosData });
        
        // Usar la URL completa con HTTPS
        const url = '/admin/horarios';
        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                id_profesional_FK: profesionalId,
                horarios: horariosData
            }),
            credentials: 'same-origin'
        })
        .then(response => {
            console.log('📥 Status:', response.status);
            console.log('📥 Headers:', response.headers.get('content-type'));
            
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('❌ Error del servidor:', text);
                    throw new Error('Error ' + response.status);
                });
            }
            
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return response.json();
            } else {
                return response.text().then(text => {
                    console.warn('⚠️ Respuesta no es JSON:', text.substring(0, 100));
                    return { success: true, message: 'Guardado pero respuesta inesperada' };
                });
            }
        })
        .then(data => {
    console.log('✅ Respuesta JSON:', data);
    if (data.success) {
        // ✅ Mostrar notificación en la página
        const notificacion = document.getElementById('notificacion-dinamica');
        const notificacionTexto = document.getElementById('notificacion-texto');
        
        notificacionTexto.textContent = data.success || data.message || 'Horario guardado correctamente';
        notificacion.classList.remove('hidden');
        
        // Cerrar modal y recargar después de 1.5 segundos
        setTimeout(() => {
            cerrarModalHorario();
            location.reload();
        }, 1500);
        
        // Ocultar notificación después de 3 segundos
        setTimeout(() => {
            notificacion.classList.add('hidden');
        }, 3000);
    } else {
        // Mostrar error en la notificación
        const notificacion = document.getElementById('notificacion-dinamica');
        const notificacionTexto = document.getElementById('notificacion-texto');
        
        notificacion.querySelector('div').className = 'bg-red-100 border-2 border-red-400 text-red-700 px-6 py-3 rounded-lg shadow-lg flex items-center gap-2';
        notificacion.querySelector('span:first-child').textContent = '❌';
        notificacionTexto.textContent = data.message || 'No se pudo guardar';
        notificacion.classList.remove('hidden');
        
        setTimeout(() => {
            notificacion.classList.add('hidden');
        }, 3000);
    }
})
        .catch(error => {
            console.error('❌ Error completo:', error);
            alert('❌ Error al guardar: ' + error.message);
        });
        
        return false;
    });
} else {
    console.error('❌ Formulario de horarios NO encontrado');
}

document.getElementById('modal-horario')?.addEventListener('click', function(e) { if (e.target === this) cerrarModalHorario(); });
        
    </script>
</body>
</html>