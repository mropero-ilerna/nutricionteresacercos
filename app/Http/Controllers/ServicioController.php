<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servicio;

class ServicioController extends Controller
{

    // LISTADO DE SERVICIOS

    public function index()
    {
        $servicios = Servicio::all();
        return view('servicios.index', compact('servicios'));
    }


    // Mostrar el formulario para crear un nuevo servicio.
    public function create()
    {
        return view('servicios.create');
    }


    // Guardar un nuevo servicio en la base de datos.
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'nullable'
        ]);

        Servicio::create($request->all());
        return redirect()->route('servicios.index')->with('success', 'Servicio creado correctamente.');
    }


    // Mostrar el formulario para editar un servicio existente.
    public function edit(Servicio $servicio)
    {
        return view('servicios.edit', compact('servicio'));
    }


    // Actualizar un servicio existente en la base de datos.
    public function update(Request $request, Servicio $servicio)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'nullable'
        ]);

        $servicio->update($request->all());
        return redirect()->route('servicios.index')->with('success', 'Servicio actualizado correctamente.');
    }


    // Eliminar un servicio de la base de datos.
    public function destroy(Servicio $servicio)
    {
        $servicio->delete();
        return redirect()->route('servicios.index')->with('success', 'Servicio eliminado correctamente.');
    }
}