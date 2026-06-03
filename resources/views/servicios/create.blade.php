@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Nuevo Servicio</h1>

    <form action="{{ route('servicios.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="nombre" class="block mb-1">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="w-full border border-gray-300 px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500" required>
        </div>
        <div class="mb-4">
            <label for="descripcion" class="block mb-1">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="w-full border border-gray-300 px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
        </div>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Guardar Servicio</button>
    </form>
</div>
@endsection