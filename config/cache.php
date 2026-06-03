<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Almacén de caché por defecto
    |--------------------------------------------------------------------------
    |
    | Esta opción define el sistema de caché que se utilizará por defecto
    | en la aplicación. Se usará este almacén siempre que no se especifique
    | otro explícitamente al realizar operaciones de caché.
    |
    */

    'default' => env('CACHE_STORE', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Almacenes de caché (Cache Stores)
    |--------------------------------------------------------------------------
    |
    | Aquí puedes definir todos los sistemas de caché disponibles en la
    | aplicación, junto con sus drivers.
    |
    | Puedes tener varios almacenes usando el mismo driver para separar
    | distintos tipos de datos en caché.
    |
    | Drivers soportados:
    | "array", "database", "file", "memcached",
    | "redis", "dynamodb", "octane",
    | "failover", "null"
    |
    */

    'stores' => [

        // Caché en memoria (solo durante la ejecución)
        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        // Caché en base de datos
        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        // Caché en archivos
        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

        // Caché usando Memcached
        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [
                // Configuraciones avanzadas opcionales
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],
            'servers' => [
                [
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port' => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        // Caché usando Redis
        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        // Caché usando DynamoDB (AWS)
        'dynamodb' => [
            'driver' => 'dynamodb',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        // Caché optimizada para Laravel Octane
        'octane' => [
            'driver' => 'octane',
        ],

        // Sistema de fallback (si falla uno usa otro)
        'failover' => [
            'driver' => 'failover',
            'stores' => [
                'database',
                'array',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Prefijo de claves de caché
    |--------------------------------------------------------------------------
    |
    | Cuando varias aplicaciones usan el mismo sistema de caché (Redis,
    | Memcached, etc.), puede haber conflictos entre claves.
    |
    | Este prefijo se añade a todas las claves para evitar colisiones.
    |
    */

    'prefix' => env(
        'CACHE_PREFIX',
        Str::slug((string) env('APP_NAME', 'laravel')) . '-cache-'
    ),

];