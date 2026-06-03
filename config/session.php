<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Driver de sesión por defecto
    |--------------------------------------------------------------------------
    |
    | Define el sistema donde se almacenan las sesiones de los usuarios.
    |
    | Laravel permite varios métodos de almacenamiento.
    |
    | Drivers soportados:
    | file, cookie, database, memcached, redis, dynamodb, array
    |
    */

    'driver' => env('SESSION_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Tiempo de vida de la sesión
    |--------------------------------------------------------------------------
    |
    | Define cuántos minutos puede estar una sesión inactiva antes de expirar.
    |
    | Si expire_on_close = true, la sesión se cierra al cerrar el navegador.
    |
    */

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /*
    |--------------------------------------------------------------------------
    | Encriptación de sesión
    |--------------------------------------------------------------------------
    |
    | Si está activado, todos los datos de sesión se cifran automáticamente.
    |
    */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /*
    |--------------------------------------------------------------------------
    | Ubicación de sesiones en archivo
    |--------------------------------------------------------------------------
    |
    | Si usas driver "file", aquí se guardan los archivos de sesión.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Conexión de base de datos para sesiones
    |--------------------------------------------------------------------------
    |
    | Se usa cuando el driver es "database" o "redis".
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Tabla de sesiones
    |--------------------------------------------------------------------------
    |
    | Define la tabla donde se almacenan las sesiones en base de datos.
    |
    */

    'table' => env('SESSION_TABLE', 'sessions'),

    /*
    |--------------------------------------------------------------------------
    | Almacén de caché para sesiones
    |--------------------------------------------------------------------------
    |
    | Se usa cuando las sesiones están basadas en cache (redis, memcached).
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Limpieza automática de sesiones
    |--------------------------------------------------------------------------
    |
    | Probabilidad de eliminar sesiones antiguas automáticamente.
    |
    | Por defecto: 2% de probabilidad.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Nombre de la cookie de sesión
    |--------------------------------------------------------------------------
    |
    | Nombre que tendrá la cookie en el navegador del usuario.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')) . '-session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Ruta de la cookie
    |--------------------------------------------------------------------------
    |
    | Define en qué rutas del sitio será válida la cookie.
    |
    */

    'path' => env('SESSION_PATH', '/'),

    /*
    |--------------------------------------------------------------------------
    | Dominio de la cookie
    |--------------------------------------------------------------------------
    |
    | Define los dominios donde la cookie será válida.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Cookies seguras (HTTPS)
    |--------------------------------------------------------------------------
    |
    | Si está activado, la cookie solo funciona con HTTPS.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Solo HTTP
    |--------------------------------------------------------------------------
    |
    | Evita que JavaScript acceda a la cookie (más seguridad).
    |
    */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    |--------------------------------------------------------------------------
    | Política Same-Site
    |--------------------------------------------------------------------------
    |
    | Controla cómo se envían las cookies en peticiones externas.
    |
    | Valores: lax, strict, none, null
    |
    */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /*
    |--------------------------------------------------------------------------
    | Cookies particionadas
    |--------------------------------------------------------------------------
    |
    | Mejora seguridad en contextos de sitios cruzados.
    |
    */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];