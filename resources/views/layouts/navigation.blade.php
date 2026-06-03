<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">

    <!-- MENÚ PRINCIPAL -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">

                <!-- LOGO -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- ENLACES DE NAVEGACIÓN -->
                <div class="hidden sm:flex sm:items-center sm:ms-10">
                    <div class="flex items-center gap-8">

                        <!-- PANEL DE CONTROL -->
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            🏠 Panel de Control
                        </x-nav-link>

                        <!-- MENÚ CITAS (DESPLEGABLE) -->
                        <x-dropdown align="left" width="48">

                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 
                                               hover:text-gray-700 dark:hover:text-gray-300 
                                               transition ease-in-out duration-150 rounded-md">

                                    📅 Citas

                                    <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>

                                </button>
                            </x-slot>

                            <x-slot name="content">

                                <!-- VER CITAS -->
                                <x-dropdown-link :href="route('citas.index')">
                                    📋 Ver citas
                                </x-dropdown-link>

                                <!-- HISTORIAL -->
                                <x-dropdown-link :href="route('citas.historial')">
                                    📂 Historial
                                </x-dropdown-link>

                                <!-- NUEVA CITA (solo si puede gestionar) -->
                                @if(auth()->user()->puede_gestionar || auth()->user()->is_admin)
                                    <x-dropdown-link :href="route('citas.create')" class="text-green-600 font-semibold">
                                        ➕ Nueva cita
                                    </x-dropdown-link>
                                @endif
    
                            </x-slot>
                        </x-dropdown>

                        <!-- ADMIN -->
                        @if(auth()->user()->is_admin)
                            <x-dropdown align="left" width="48">

                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 
                                                   hover:text-gray-700 dark:hover:text-gray-300 
                                                   transition ease-in-out duration-150 rounded-md">

                                        ⚙ Opciones Admin

                                        <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>

                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('admin.permisos')">
                                        🔐 Permisos
                                    </x-dropdown-link>

                                    <x-dropdown-link :href="route('profesionales.create')">
                                        👨🏻‍⚕️ Crear profesional
                                    </x-dropdown-link>
                                </x-slot>

                            </x-dropdown>
                        @endif

                    </div>
                </div>
            </div>

            <!-- USUARIO / PERFIL -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 
                                       hover:text-gray-700 dark:hover:text-gray-300 transition rounded-md">

                            <div> {{ Auth::user()->nombre }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            👤 Perfil
                        </x-dropdown-link>

                        <!-- CERRAR SESIÓN -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                🚪 Cerrar sesión
                            </x-dropdown-link>
                        </form>

                    </x-slot>
                </x-dropdown>
            </div>

            <!-- MENÚ MÓVIL (HAMBURGUESA) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

</nav>