<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Servicio;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProfesionalController extends Controller
{
    /**
     * Mostrar el formulario para crear un nuevo profesional.
     */
    public function create()
    {
        return view('profesionales.create');
    }
    
    /**
     * Guardar un nuevo profesional en la base de datos.
     */
    public function store(Request $request)
    {
        try {
            // ✅ VALIDACIÓN
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
                'rol' => 'required|in:nutricionista,psicólogo,médico',
                'servicio_nombre' => 'required|string|max:255',
                'servicio_desc' => 'nullable|string',
                'servicio_tipo' => 'required|in:online,presencial,conjunta',
            ], [
                'email.unique' => 'Este email ya está registrado',
                'rol.in' => 'El rol seleccionado no es válido',
            ]);

            // ✅ TRANSACCIÓN: Crear Usuario + Servicio juntos o ninguno
            $result = DB::transaction(function () use ($validated) {
                // 1. Crear el profesional
                $profesional = User::create([
                    'nombre' => $validated['nombre'],
                    'apellidos' => $validated['apellidos'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'rol' => $validated['rol'],
                    'puede_gestionar' => true,
                    'force_password_change' => true,
                ]);

                // 2. Crear su servicio asociado
                Servicio::create([
                    'nombre' => $validated['servicio_nombre'],
                    'descripcion' => $validated['servicio_desc'] ?? null,
                    'tipo' => $validated['servicio_tipo'],
                    'id_profesional_FK' => $profesional->id,
                ]);

                return $profesional;
            });

            Log::info('✅ Profesional creado: ' . $result->email);

            return redirect()->route('admin.permisos')
                ->with('success', 'Profesional creado correctamente. Deberá cambiar su contraseña al entrar.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('❌ Validación fallida: ' . json_encode($e->errors()));
            return back()
                ->withErrors($e->errors())
                ->withInput();
                
        } catch (\Exception $e) {
            Log::error('❌ ERROR al crear profesional: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()
                ->with('error', 'Error al crear el profesional: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Eliminar profesional.
     */
    public function destroy($id)
    {
        try {
            $profesional = User::findOrFail($id);
            
            // 🔒 SEGURIDAD: Solo admin puede eliminar
            if (!Auth::user()->is_admin) {
                abort(403, 'Acción no permitida.');
            }
            
            // 🔒 PROTECCIÓN: No eliminar admins
            if ($profesional->is_admin) {
                return back()->with('error', 'No se puede eliminar un administrador.');
            }
            
            // 🔒 PROTECCIÓN: Solo eliminar profesionales válidos
            if (!in_array($profesional->rol, ['nutricionista', 'psicólogo', 'médico'])) {
                return back()->with('error', 'Este usuario no es un profesional.');
            }
            
            // 🔒 Eliminar en transacción: servicio primero, luego usuario
            DB::transaction(function () use ($profesional) {
                // Eliminar su servicio si existe
                Servicio::where('id_profesional_FK', $profesional->id)->delete();
                
                // Eliminar el profesional
                $profesional->delete();
            });
            
            Log::info('✅ Profesional eliminado: ' . $profesional->email);
            
            return back()->with('success', 'Profesional eliminado correctamente.');
            
        } catch (\Exception $e) {
            Log::error('❌ ERROR al eliminar profesional: ' . $e->getMessage());
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}