<?php

use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | Valores por defecto de autenticación
    |--------------------------------------------------------------------------
    |
    | Esta opción define el "guard" de autenticación por defecto y el
    | "broker" para el reseteo de contraseñas de la aplicación.
    | Puedes cambiar estos valores si lo necesitas, aunque los
    | predeterminados suelen ser válidos para la mayoría de casos.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards de autenticación
    |--------------------------------------------------------------------------
    |
    | Aquí puedes definir todos los guards de autenticación de la aplicación.
    | Por defecto Laravel utiliza sesiones junto con Eloquent para gestionar
    | los usuarios autenticados.
    |
    | Cada guard utiliza un provider que define cómo se obtienen los usuarios
    | desde la base de datos u otro sistema de almacenamiento.
    |
    | Soportado: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Proveedores de usuarios (User Providers)
    |--------------------------------------------------------------------------
    |
    | Los providers indican cómo se recuperan los usuarios de la base de datos.
    | Normalmente se utiliza Eloquent.
    |
    | Si tienes múltiples tablas o modelos de usuario, puedes definir varios
    | providers y asignarlos a diferentes guards.
    |
    | Soportado: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        // Alternativa usando consultas directas a la base de datos:
        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Reseteo de contraseñas
    |--------------------------------------------------------------------------
    |
    | Estas opciones configuran el comportamiento del sistema de recuperación
    | de contraseñas de Laravel, incluyendo la tabla donde se almacenan los
    | tokens y el provider de usuarios.
    |
    | "expire" indica en minutos cuánto tiempo es válido el token.
    | "throttle" limita cada cuántos segundos se pueden generar nuevos tokens.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tiempo de confirmación de contraseña
    |--------------------------------------------------------------------------
    |
    | Define cuántos segundos puede pasar antes de que expire la confirmación
    | de contraseña y el usuario tenga que volver a introducirla.
    |
    | Por defecto son 3 horas (10800 segundos).
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];