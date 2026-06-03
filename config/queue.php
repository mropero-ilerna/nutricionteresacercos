<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Conexión por defecto de colas (queues)
    |--------------------------------------------------------------------------
    |
    | Laravel permite gestionar tareas en segundo plano usando colas.
    | Aquí se define qué conexión se usará por defecto.
    |
    */

    'default' => env('QUEUE_CONNECTION', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Conexiones de colas
    |--------------------------------------------------------------------------
    |
    | Aquí se configuran todos los sistemas de colas disponibles.
    | Cada uno permite procesar tareas en segundo plano.
    |
    | Drivers disponibles:
    | sync, database, beanstalkd, sqs, redis, deferred, background, failover, null
    |
    */

    'connections' => [

        // Ejecución inmediata (sin cola real)
        'sync' => [
            'driver' => 'sync',
        ],

        // Cola en base de datos (la más usada en proyectos Laravel básicos)
        'database' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => env('DB_QUEUE', 'default'),
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
            'after_commit' => false,
        ],

        // Beanstalkd (sistema externo de colas)
        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => env('BEANSTALKD_QUEUE_HOST', 'localhost'),
            'queue' => env('BEANSTALKD_QUEUE', 'default'),
            'retry_after' => (int) env('BEANSTALKD_QUEUE_RETRY_AFTER', 90),
            'block_for' => 0,
            'after_commit' => false,
        ],

        // AWS SQS (servicio de colas en la nube)
        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],

        // Redis (cola rápida en memoria)
        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_QUEUE_CONNECTION', 'default'),
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            'block_for' => null,
            'after_commit' => false,
        ],

        // Ejecución diferida
        'deferred' => [
            'driver' => 'deferred',
        ],

        // Procesamiento en segundo plano
        'background' => [
            'driver' => 'background',
        ],

        // Failover: intenta varias conexiones si una falla
        'failover' => [
            'driver' => 'failover',
            'connections' => [
                'database',
                'deferred',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Batch de trabajos (Job Batching)
    |--------------------------------------------------------------------------
    |
    | Permite agrupar múltiples trabajos en una sola ejecución controlada.
    |
    */

    'batching' => [
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Trabajos fallidos
    |--------------------------------------------------------------------------
    |
    | Aquí se configura cómo se almacenan los trabajos que han fallado.
    | Esto permite depuración y reintentos.
    |
    */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'failed_jobs',
    ],

];