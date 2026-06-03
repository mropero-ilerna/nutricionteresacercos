<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\PsrLogMessageProcessor;

return [

    /*
    |--------------------------------------------------------------------------
    | Canal de log por defecto
    |--------------------------------------------------------------------------
    |
    | Define el canal de logs que se utilizará por defecto en la aplicación.
    | Debe coincidir con uno de los canales definidos más abajo.
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Canal de logs de deprecación
    |--------------------------------------------------------------------------
    |
    | Este canal se usa para registrar avisos sobre funciones obsoletas
    | (deprecated) de PHP o librerías.
    |
    | Sirve para preparar la aplicación para futuras versiones.
    |
    */

    'deprecations' => [
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        'trace' => env('LOG_DEPRECATIONS_TRACE', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Canales de logs
    |--------------------------------------------------------------------------
    |
    | Aquí se configuran todos los canales de registro de la aplicación.
    |
    | Laravel usa Monolog, que permite múltiples tipos de salida:
    | archivos, consola, Slack, syslog, etc.
    |
    | Drivers disponibles:
    | "single", "daily", "slack", "syslog",
    | "errorlog", "monolog", "custom", "stack"
    |
    */

    'channels' => [

        // Canal "stack": agrupa varios canales
        'stack' => [
            'driver' => 'stack',
            'channels' => explode(',', (string) env('LOG_STACK', 'single')),
            'ignore_exceptions' => false,
        ],

        // Log en un único archivo
        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        // Logs diarios (rota archivos automáticamente)
        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => env('LOG_DAILY_DAYS', 14),
            'replace_placeholders' => true,
        ],

        // Envío de logs a Slack (para alertas)
        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => env('LOG_SLACK_USERNAME', env('APP_NAME', 'Laravel')),
            'emoji' => env('LOG_SLACK_EMOJI', ':boom:'),
            'level' => env('LOG_LEVEL', 'critical'),
            'replace_placeholders' => true,
        ],

        // Papertrail (servicio externo de logs)
        'papertrail' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => env('LOG_PAPERTRAIL_HANDLER', SyslogUdpHandler::class),
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
                'connectionString' => 'tls://' . env('PAPERTRAIL_URL') . ':' . env('PAPERTRAIL_PORT'),
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        // Logs en salida de error estándar (útil en servidores)
        'stderr' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'handler_with' => [
                'stream' => 'php://stderr',
            ],
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'processors' => [PsrLogMessageProcessor::class],
        ],

        // Logs del sistema (syslog del servidor)
        'syslog' => [
            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
            'facility' => env('LOG_SYSLOG_FACILITY', LOG_USER),
            'replace_placeholders' => true,
        ],

        // Logs de errores PHP
        'errorlog' => [
            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        // Canal vacío (no registra nada)
        'null' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        // Canal de emergencia (fallback si todo falla)
        'emergency' => [
            'path' => storage_path('logs/laravel.log'),
        ],

    ],

];