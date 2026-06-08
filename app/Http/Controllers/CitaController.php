<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\User;
use App\Models\Servicio;
use App\Models\TipoSesion; 
use App\Models\Nota;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Carbon\Carbon;
use App\Services\HorarioService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    private $horarioService;

    public function __construct(HorarioService $horarioService)
    {
        $this->horarioService = $horarioService;
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR CITAS PASADAS
    |--------------------------------------------------------------------------
    */
    private function actualizarCitasPasadas()
    {
        Cita::where('estado', 'pendiente')
            ->where('fecha', '<', now())
            ->update(['estado' => 'completada']);
    }

    /*
    |--------------------------------------------------------------------------
    | LISTADO DE CITAS
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $user = Auth::user();
        $this->actualizarCitasPasadas();
        
        $query = Cita::with(['paciente', 'profesional', 'servicio'])
            ->where('estado', 'pendiente');

        if ($request->filled('buscar_paciente')) {
            $search = $request->buscar_paciente;
            $query->whereHas('paciente', function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellidos', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('profesional_id')) {
            $query->where('id_profesional_FK', $request->profesional_id);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }

        $citas = $query->orderBy('fecha', 'asc')->paginate(15);

        $profesionales = collect();
        if ($user->is_admin || $user->puede_gestionar) {
            $profesionales = User::whereIn('rol', ['nutricionista', 'psicólogo', 'médico'])
                ->orderBy('nombre')
                ->get();
        }

        return view('citas.index', compact('citas', 'profesionales'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULARIO CREAR CITA
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $user = Auth::user();

        if (!($user->is_admin || $user->puede_gestionar)) {
            abort(403);
        }

        $pacientes = User::where('rol', 'paciente')->get();

        $profesionales = User::whereIn('rol', ['nutricionista', 'psicólogo', 'médico'])
            ->with('servicio')
            ->get();

        $tiposSesion = TipoSesion::where('activa', true)->get();

        return view('citas.create', compact('pacientes', 'profesionales', 'tiposSesion'));
    }

    /*
    |--------------------------------------------------------------------------
    | GUARDAR CITA
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
{
    $user = Auth::user();

    if (!($user->is_admin || $user->puede_gestionar)) {
        abort(403);
    }

    Log::info('📝 INICIO CREACIÓN CITA - Datos:', $request->all());

    try {
        // ✅ VALIDACIÓN
        $validated = $request->validate([
            'email_usuario' => 'required|email',
            'id_profesional_FK' => 'required|exists:users,id',
            'id_tipo_sesion_FK' => 'required|exists:tipo_sesions,id',
            'fecha' => 'required|date',
            'hora' => 'required',
            'tipo' => 'required|in:online,presencial',
            'telefono' => 'nullable|digits:9',
        ], [
            'id_profesional_FK.exists' => 'El profesional seleccionado no existe',
            'id_tipo_sesion_FK.exists' => 'El tipo de sesión no existe',
            'hora.required' => 'Por favor, selecciona una hora disponible',
        ]);

        Log::info('✅ Validación pasada');

        // 🔒 REGLA 24h
        $fechaCita = Carbon::parse($request->fecha . ' ' . $request->hora);
        if ($fechaCita->lt(now()->addHours(24))) {
            Log::warning('⚠️ Cita rechazada por regla 24h');
            
            // Si es AJAX, devolver JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Las nuevas citas deben reservarse con al menos 24 horas de antelación.'
                ], 422);
            }
            
            return back()->with('error', 'Las nuevas citas deben reservarse con al menos 24 horas de antelación.');
        }

        // 👤 BUSCAR/CREAR USUARIO
        $email = trim($request->email_usuario);
        $usuario = User::where('email', $email)->first();

        if (!$usuario) {
            Log::info('🆕 Creando nuevo usuario: ' . $email);
            $passwordPlano = Str::random(10);

            $usuario = User::create([
                'nombre' => $request->nombre ?? 'Paciente',
                'apellidos' => $request->apellidos ?? 'Nuevo',
                'email' => $email,
                'telefono' => $request->telefono ?? null,
                'password' => Hash::make($passwordPlano),
                'rol' => 'paciente',
                'force_password_change' => true,
            ]);

            Log::info('✅ Usuario creado con ID: ' . $usuario->id);
        } else {
            Log::info('👤 Usuario existente ID: ' . $usuario->id);
        }

        // 👨‍⚕️ PROFESIONAL Y SERVICIO
        $profesional = User::findOrFail($request->id_profesional_FK);
        Log::info('👨‍⚕️ Profesional: ' . $profesional->nombre . ' (ID: ' . $profesional->id . ')');

        $servicio = Servicio::where('id_profesional_FK', $profesional->id)->first();

        if (!$servicio) {
            Log::error('❌ Profesional sin servicio: ID ' . $profesional->id);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este profesional no tiene servicio asignado'
                ], 422);
            }
            
            return back()->with('error', 'Este profesional no tiene servicio asignado');
        }

        Log::info('🏥 Servicio encontrado: ' . $servicio->nombre . ' (ID: ' . $servicio->id . ')');

        // 📅 CREAR CITA
        $inicio = Carbon::parse($request->fecha . ' ' . $request->hora);
        $fechaParaDB = $inicio->format('Y-m-d H:i:s');

        Log::info('💾 Creando cita...', [
            'id_usuario_FK' => $usuario->id,
            'id_profesional_FK' => $profesional->id,
            'id_servicio_FK' => $servicio->id,
            'id_tipo_sesion_FK' => $request->id_tipo_sesion_FK,
            'fecha' => $fechaParaDB,
            'tipo' => $request->tipo,
        ]);

        $cita = DB::transaction(function () use ($usuario, $profesional, $servicio, $request, $fechaParaDB) {
            return Cita::create([
                'id_usuario_FK' => $usuario->id,
                'id_profesional_FK' => $profesional->id,
                'id_servicio_FK' => $servicio->id,
                'id_tipo_sesion_FK' => $request->id_tipo_sesion_FK,
                'fecha' => $fechaParaDB,
                'tipo' => $request->tipo,
                'estado' => 'pendiente',
            ]);
        });

        Log::info('✅ CITA CREADA CON ÉXITO - ID: ' . $cita->id);

        // Si es AJAX, devolver JSON
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cita creada correctamente.',
                'cita' => $cita
            ]);
        }

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita creada correctamente.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('❌ Error de validación:', $e->errors());
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        }
        
        return back()
            ->withErrors($e->errors())
            ->withInput();
                
    } catch (\Exception $e) {
        Log::error('❌ ERROR AL CREAR CITA: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la cita: ' . $e->getMessage()
            ], 500);
        }
        
        return back()
            ->with('error', 'Error al crear la cita: ' . $e->getMessage())
            ->withInput();
    }
}

    /*
    |--------------------------------------------------------------------------
    | HISTORIAL (CITAS COMPLETADAS)
    |--------------------------------------------------------------------------
    */
    public function historial(Request $request)
    {
        $user = Auth::user();

        $query = Cita::with(['paciente', 'profesional', 'servicio'])
                     ->where('estado', 'completada');

        if (!$user->is_admin) {
            $query->where('id_profesional_FK', $user->id);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }
        if ($user->is_admin && $request->filled('profesional_id')) {
            $query->where('id_profesional_FK', $request->profesional_id);
        }

        $citas = $query->orderBy('fecha', 'desc')->paginate(10);
        
        $profesionales = $user->is_admin 
            ? User::whereIn('rol', ['nutricionista', 'psicólogo', 'médico'])->get() 
            : collect();

        return view('citas.historial', compact('citas', 'profesionales'));
    }

    /*
    |--------------------------------------------------------------------------
    | HORARIOS DISPONIBLES (API)
    |--------------------------------------------------------------------------
    */
    public function horasDisponibles(Request $request)
    {
        $profesional = User::find($request->id_profesional_FK);
        $fecha = $request->fecha;

        \Log::info("🔍 Buscando horas para:", [
            'profesional' => $profesional?->nombre,
            'fecha' => $fecha,
        ]);

        if (!$profesional || $profesional->rol === 'médico') {
            return response()->json([]);
        }

        $carbon = Carbon::parse($fecha);
        $diasIso = [1 => 'lunes', 2 => 'martes', 3 => 'miercoles', 4 => 'jueves', 5 => 'viernes', 6 => 'sabado', 7 => 'domingo'];
        $diaEs = $diasIso[$carbon->dayOfWeekIso] ?? null;

        \Log::info("Día calculado: $diaEs (ISO: " . $carbon->dayOfWeekIso . ")");

        $horario = \App\Models\Horario::where('id_profesional_FK', $profesional->id)
            ->where('dia_semana', $diaEs)
            ->where('activo', true)
            ->first();

        // ✅ CORREGIDO: Pasar array en lugar de string
        \Log::info("Horario encontrado:", [
            'existe' => $horario !== null,
            'datos' => $horario?->toArray()
        ]);

        if (!$horario) {
            return response()->json([]);
        }

        $inicio = Carbon::parse($horario->hora_inicio);
        $fin = Carbon::parse($horario->hora_fin);
        $intervalo = 30;

        \Log::info("Generando horas:", [
            'inicio' => $inicio->format('H:i'),
            'fin' => $fin->format('H:i'),
        ]);

        $horas = [];
        $actual = clone $inicio;

        while ($actual < $fin) {
            if ($fecha === now()->format('Y-m-d') && $actual <= now()) {
                $actual->addMinutes($intervalo);
                continue;
            }

            $existeCita = \App\Models\Cita::where('id_profesional_FK', $profesional->id)
                ->whereDate('fecha', $fecha)
                ->whereTime('fecha', '>=', $actual->format('H:i:00'))
                ->whereTime('fecha', '<', $actual->copy()->addMinutes($intervalo)->format('H:i:00'))
                ->where('estado', 'pendiente')
                ->exists();

            if (!$existeCita) {
                $horas[] = $actual->format('H:i');
            }

            $actual->addMinutes($intervalo);
        }

        \Log::info("Horas generadas:", $horas);

        return response()->json($horas);
    }

    /*
    |--------------------------------------------------------------------------
    | EDITAR CITA
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $cita = Cita::findOrFail($id);
        $pacientes = User::where('rol', 'paciente')->get();
        $profesionales = User::whereIn('rol', ['nutricionista', 'psicólogo', 'médico'])
            ->with('servicio')
            ->get();
        $servicios = Servicio::where('id_profesional_FK', $cita->id_profesional_FK)->get();
        $tiposSesion = TipoSesion::where('activa', true)->get();

        return view('citas.edit', compact('cita', 'pacientes', 'profesionales', 'servicios', 'tiposSesion'));
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR CITA
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        
        if (!($user->is_admin || $user->puede_gestionar)) {
            return back()->with('error', 'No tienes permisos para modificar citas.');
        }

        $cita = Cita::findOrFail($id);

        if ($cita->fecha->gt(now()) && $cita->fecha->lt(now()->addHours(24))) {
            return back()->with('error', 'No se pueden modificar citas con menos de 24 horas de antelación. Contacta con administración para cambios urgentes.');
        }

        $request->validate([
            'fecha' => 'required|date',
            'hora' => 'required',
            'tipo' => 'required|in:online,presencial',
        ]);

        $inicio = Carbon::parse($request->fecha . ' ' . $request->hora);

        $cita->update([
            'fecha' => $inicio,
            'tipo' => $request->tipo,
        ]);

        return redirect()->route('citas.index')->with('success', 'Cita actualizada correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | ELIMINAR CITA
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $user = Auth::user();
        
        if (!($user->is_admin || $user->puede_gestionar)) {
            return back()->with('error', 'No tienes permisos para cancelar citas.');
        }

        $cita = Cita::findOrFail($id);

        if ($cita->fecha->gt(now()) && $cita->fecha->lt(now()->addHours(24))) {
            return back()->with('error', 'No se pueden cancelar citas con menos de 24 horas de antelación. Contacta con administración.');
        }

        $cita->delete();

        return redirect()->route('citas.index')->with('success', 'Cita cancelada correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | MARCAR CITA COMO COMPLETADA
    |--------------------------------------------------------------------------
    */
    public function completar($id)
    {
        $user = Auth::user();
        
        if (!($user->is_admin || $user->puede_gestionar)) {
            return back()->with('error', 'No tienes permisos para completar citas.');
        }

        $cita = Cita::findOrFail($id);
        
        if ($cita->estado !== 'pendiente') {
            return back()->with('error', 'Esta cita no está pendiente.');
        }
        
        $cita->estado = 'completada';
        $cita->save();
        
        return redirect()->route('citas.historial')->with('success', 'Cita marcada como completada.');
    }

    /*
    |--------------------------------------------------------------------------
    | OBTENER NOTAS DE UNA CITA (API)
    |--------------------------------------------------------------------------
    */
    public function getNotas($citaId)
    {
        $cita = Cita::findOrFail($citaId);
        $user = Auth::user();
        
        $notas = Nota::with('profesional')
            ->where('id_cita_FK', $citaId)
            ->where(function($q) use ($user) {
                $q->where('privada', false)
                  ->orWhere('id_profesional_FK', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($nota) use ($user) {
                return [
                    'id' => $nota->id,
                    'contenido' => $nota->contenido,
                    'fecha' => $nota->created_at->format('d/m/Y H:i'),
                    'profesional_nombre' => $nota->profesional->nombre . ' ' . $nota->profesional->apellidos,
                    'puede_eliminar' => $nota->id_profesional_FK === $user->id || $user->is_admin,
                ];
            });
        
        return response()->json($notas);
    }

    /*
    |--------------------------------------------------------------------------
    | OBTENER DÍAS DISPONIBLES (API)
    |--------------------------------------------------------------------------
    */
    public function diasDisponibles(Request $request)
    {
        $profesional = User::find($request->id_profesional_FK);

        if (!$profesional || $profesional->rol === 'médico') {
            return response()->json([]);
        }

        $horarios = \App\Models\Horario::where('id_profesional_FK', $profesional->id)
            ->where('activo', true)
            ->pluck('dia_semana')
            ->toArray();

        if (empty($horarios)) {
            return response()->json([]);
        }

        $diasMap = [
            'lunes' => 1, 'martes' => 2, 'miercoles' => 3, 
            'jueves' => 4, 'viernes' => 5, 'sabado' => 6, 'domingo' => 0
        ];

        $diasConHorario = [];
        foreach ($horarios as $dia) {
            if (isset($diasMap[$dia])) {
                $diasConHorario[] = $diasMap[$dia];
            }
        }

        $diasDisponibles = [];
        $hoy = now()->startOfDay();

        for ($i = 0; $i < 14; $i++) {
            $fecha = $hoy->copy()->addDays($i);
            $diaSemanaNum = (int)$fecha->format('w');

            if (in_array($diaSemanaNum, $diasConHorario)) {
                if ($fecha >= $hoy) {
                    $diasDisponibles[] = $fecha->format('Y-m-d');
                }
            }
        }

        return response()->json($diasDisponibles);
    }

    /*
    |--------------------------------------------------------------------------
    | OBTENER RESUMEN DE HORARIO (API)
    |--------------------------------------------------------------------------
    */
    public function getHorarioResumen($id)
    {
        $horarios = \App\Models\Horario::where('id_profesional_FK', $id)
            ->where('activo', true)
            ->orderByRaw("FIELD(dia_semana, 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo')")
            ->get();

        $resumen = [];
        foreach ($horarios as $h) {
            $inicio = $h->hora_inicio;
            $fin = $h->hora_fin;
            
            if (strpos($inicio, ' ') !== false) {
                $inicio = explode(' ', $inicio)[1];
            }
            if (strpos($fin, ' ') !== false) {
                $fin = explode(' ', $fin)[1];
            }
            
            $inicio = substr($inicio, 0, 5);
            $fin = substr($fin, 0, 5);
            
            $resumen[] = [
                'dia' => $h->dia_semana,
                'hora' => $inicio . ' - ' . $fin
            ];
        }

        return response()->json($resumen);
    }
}