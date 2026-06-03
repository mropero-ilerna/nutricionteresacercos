<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfesionalController;
use App\Http\Controllers\PasswordController;
use App\Models\Servicio;

// BIENVENIDA
Route::get('/', fn () => view('welcome'));

// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// AUTH REQUIRED
Route::middleware('auth')->group(function () {

    // PERFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CITAS
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::get('/citas/create', [CitaController::class, 'create'])->name('citas.create');
    Route::post('/citas/{id}/completar', [CitaController::class, 'completar'])->name('citas.completar'); 
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    Route::get('/citas/{id}/edit', [CitaController::class, 'edit'])->name('citas.edit');
    Route::put('/citas/{id}', [CitaController::class, 'update'])->name('citas.update');
    Route::delete('/citas/{id}', [CitaController::class, 'destroy'])->name('citas.destroy');

    // HISTORIAL CITAS
    Route::get('/citas/historial', [CitaController::class, 'historial'])->name('citas.historial');

    // AJAX DÍAS
    Route::get('/dias-disponibles', [CitaController::class, 'diasDisponibles']);

    // AJAX HORAS
    Route::get('/horas-disponibles', [CitaController::class, 'horasDisponibles'])->name('citas.horas');

    // AJAX CHECK EMAIL
    Route::get('/usuarios/check-email', [UserController::class, 'checkEmail']);

    // SERVICIOS
    Route::resource('servicios', ServicioController::class);
    Route::get('/api/servicio-profesional/{id}', function ($id) {
        return Servicio::where('id_profesional_FK', $id)->first();
    });

    // 👑 ADMIN: Gestión de Permisos (CORREGIDO)
    Route::get('/admin/permisos', [AdminController::class, 'permisos'])->name('admin.permisos');
    Route::patch('/admin/permisos/{id}', [AdminController::class, 'cambiarPermiso'])->name('admin.permisos.update');

    // PROFESIONALES (CREAR) - SOLO ADMIN
    Route::middleware('admin')->group(function () {
        Route::get('/profesionales/create', [ProfesionalController::class, 'create'])->name('profesionales.create');
        Route::post('/profesionales', [ProfesionalController::class, 'store'])->name('profesionales.store');
        // Admin: Resetear contraseña de profesional
Route::post('/admin/profesionales/{id}/update-password', [AdminController::class, 'updatePassword'])
    ->name('admin.profesionales.update-password');
    });

    // Eliminar profesional
    Route::delete('/profesionales/{id}', [ProfesionalController::class, 'destroy'])->name('profesionales.destroy');

    // CAMBIAR CONTRASEÑA (EN PERFIL)
    Route::put('/profile/password', [PasswordController::class, 'update'])
        ->middleware('auth')
        ->name('profile.password.update');

        // Cambio forzoso de contraseña (para nuevos profesionales)
Route::get('/profile/password/force-change', [ProfileController::class, 'showForceChange'])
    ->name('profile.password.force-change');
    
Route::post('/profile/password/update-force', [ProfileController::class, 'updateForceChange'])
    ->name('profile.password.update-force');

    // NOTAS COMPARTIDAS
    Route::post('/notas', [App\Http\Controllers\NotaController::class, 'store'])->name('notas.store');
    Route::delete('/notas/{id}', [App\Http\Controllers\NotaController::class, 'destroy'])->name('notas.destroy');
    Route::get('/citas/{cita}/notas', [App\Http\Controllers\CitaController::class, 'getNotas'])->name('citas.notas');
        // 🕐 ADMIN: Gestión de Horarios de Profesionales
    Route::middleware('admin')->group(function () {
        Route::get('/admin/horarios/{profesionalId}', [App\Http\Controllers\HorarioController::class, 'getHorarios'])->name('admin.horarios.get');
        Route::post('/admin/horarios', [App\Http\Controllers\HorarioController::class, 'store'])->name('admin.horarios.store');
    });
    // 🧩 ADMIN: Gestión de Tipos de Sesión
    Route::middleware('admin')->group(function () {
        Route::get('/admin/tipos-sesion', [App\Http\Controllers\TipoSesionController::class, 'index'])->name('admin.tipos-sesion.index');
        Route::post('/admin/tipos-sesion', [App\Http\Controllers\TipoSesionController::class, 'store'])->name('admin.tipos-sesion.store');
        Route::put('/admin/tipos-sesion/{id}', [App\Http\Controllers\TipoSesionController::class, 'update'])->name('admin.tipos-sesion.update');
        Route::delete('/admin/tipos-sesion/{id}', [App\Http\Controllers\TipoSesionController::class, 'destroy'])->name('admin.tipos-sesion.destroy');
    });

       // 🛡️ ADMIN: Gestión de Roles
    Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index');
    Route::post('/admin/roles', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store');
    Route::put('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update');
    Route::delete('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy');

    // OBTENER HORARIO PARA CREAR CITA (Accesible para Admin y Gestores)
    Route::get('/api/horario-profesional/{id}', [App\Http\Controllers\CitaController::class, 'getHorarioResumen'])
        ->name('api.horario.profesional');

    // Ruta temporal para rellenar roles por defecto
    Route::post('/admin/roles/seed', function() {
        $roles = [
            ['nombre' => 'Administrador', 'slug' => 'admin', 'puede_gestionar_citas' => true, 'puede_ver_historial' => true, 'puede_gestionar_pacientes' => true],
            ['nombre' => 'Nutricionista', 'slug' => 'nutricionista', 'puede_gestionar_citas' => true, 'puede_ver_historial' => true, 'puede_gestionar_pacientes' => true],
            ['nombre' => 'Psicólogo', 'slug' => 'psicólogo', 'puede_gestionar_citas' => true, 'puede_ver_historial' => true, 'puede_gestionar_pacientes' => true],
            ['nombre' => 'Médico', 'slug' => 'médico', 'puede_gestionar_citas' => false, 'puede_ver_historial' => true, 'puede_gestionar_pacientes' => true],
            ['nombre' => 'Paciente', 'slug' => 'paciente', 'puede_gestionar_citas' => false, 'puede_ver_historial' => false, 'puede_gestionar_pacientes' => false],
        ];

        foreach ($roles as $r) {
            \App\Models\Role::updateOrCreate(['slug' => $r['slug']], $r);
        }

        return back()->with('success', '✅ Roles básicos cargados correctamente.');
    })->name('admin.roles.seed');

});

require __DIR__.'/auth.php';