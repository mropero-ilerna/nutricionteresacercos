@extends('layouts.app')

@section('title', 'Nuevo Profesional')

@section('content')
<div class="container mx-auto p-6">

    {{-- TÍTULO CON MEJOR ESPACIADO --}}
   <div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.permisos') }}" class="text-gray-400 hover:text-brand-blue transition p-1 rounded-lg hover:bg-gray-100 flex-shrink-0 self-start">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </a>
    <h1 class="text-3xl font-bold text-brand-blue leading-tight">
        Nuevo Profesional
    </h1>
</div>

    {{-- MENSAJES --}}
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

    {{-- FORMULARIO UNIFICADO --}}
    <form action="{{ route('profesionales.store') }}" method="POST" class="max-w-4xl" id="form-profesional">
        @csrf

        {{-- TARJETA ÚNICA CON DOS SECCIONES --}}
        <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
            
            {{-- SECCIÓN 1: DATOS PERSONALES --}}
            <div class="p-6 md:p-8">
                <h2 class="text-lg font-bold text-brand-blue mb-6 flex items-center gap-2 pb-3 border-b border-gray-100">
                    <span class="text-xl">👤</span> Datos Personales
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- NOMBRE --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-brand-blue">
                            Nombre <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" required
                               class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition"
                               placeholder="Nombre del profesional">
                    </div>

                    {{-- APELLIDOS --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-brand-blue">
                            Apellidos <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="apellidos" value="{{ old('apellidos') }}" required
                               class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition"
                               placeholder="Apellidos completos">
                    </div>

                    {{-- EMAIL --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-brand-blue">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition"
                               placeholder="profesional@ejemplo.com">
                    </div>

                    {{-- CONTRASEÑA --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-brand-blue">
                            Contraseña <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password" required minlength="8"
                               class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition"
                               placeholder="Mínimo 8 caracteres">
                        <p class="text-xs text-gray-500">La contraseña se cifrará automáticamente</p>
                    </div>

                    {{-- ROL --}}
                    <div class="space-y-2 md:col-span-2">
                        <label class="block text-sm font-semibold text-brand-blue">
                            Rol / Especialidad <span class="text-red-500">*</span>
                        </label>
                        <select name="rol" id="rol" required
                                class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition">
                            <option value="">Selecciona una especialidad</option>
                            <option value="nutricionista" {{ old('rol') == 'nutricionista' ? 'selected' : '' }}>Nutricionista</option>
                            <option value="psicólogo" {{ old('rol') == 'psicólogo' ? 'selected' : '' }}>Psicólogo</option>
                            <option value="médico" {{ old('rol') == 'médico' ? 'selected' : '' }}>Médico</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- DIVISOR ENTRE SECCIONES --}}
            <div class="border-t border-gray-200"></div>

            {{-- SECCIÓN 2: SERVICIO ASIGNADO --}}
            <div class="p-6 md:p-8">
                <h2 class="text-lg font-bold text-brand-blue mb-6 flex items-center gap-2 pb-3 border-b border-gray-100">
                    <span class="text-xl">🏥</span> Servicio Asignado
                </h2>
                
                <p class="text-sm text-gray-600 mb-6 bg-gray-50 px-4 py-3 rounded-lg border border-gray-100">
                    Cada profesional debe tener un servicio principal asignado
                </p>

                <div class="grid grid-cols-1 gap-6">
                    {{-- NOMBRE DEL SERVICIO --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-brand-blue">
                            Nombre del Servicio <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="servicio_nombre" value="{{ old('servicio_nombre') }}" required
                               class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition"
                               placeholder="Ej: Consulta Nutrición, Terapia Psicológica...">
                    </div>

                    {{-- DESCRIPCIÓN --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-brand-blue">
                            Descripción
                        </label>
                        <textarea name="servicio_desc" rows="4"
                                  class="w-full bg-white border border-gray-300 text-gray-900 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-brand-green transition resize-y"
                                  placeholder="Describe brevemente el servicio que ofrece este profesional...">{{ old('servicio_desc') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- INPUTS OCULTOS CON form="form-profesional" PARA QUE SE ENVÍEN --}}
        <input type="hidden" name="servicio_tipo" value="presencial" form="form-profesional">

        {{-- BOTONES CON JERARQUÍA CLARA --}}
        <div class="flex flex-col sm:flex-row gap-4 mt-8">
            <button type="submit" class="btn-primary inline-flex items-center justify-center gap-2 px-6 py-3 font-semibold">
                Crear Profesional
            </button>
            <a href="{{ route('admin.permisos') }}" 
               class="inline-flex items-center justify-center px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 hover:border-gray-400 transition">
                Cancelar
            </a>
        </div>

    </form>

</div>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.querySelector('input[name="email"]');
    emailInput?.addEventListener('blur', function() {
        const email = this.value;
        if (email && !email.includes('@')) {
            this.classList.add('border-red-500');
        } else {
            this.classList.remove('border-red-500');
        }
    });
});
</script>
@endsection