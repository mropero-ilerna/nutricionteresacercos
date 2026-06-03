<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mailer por defecto
    |--------------------------------------------------------------------------
    |
    | Este valor define el sistema de envío de correos que se usará por
    | defecto en la aplicación.
    |
    | Si no se especifica otro mailer, Laravel usará este.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Configuración de mailers
    |--------------------------------------------------------------------------
    |
    | Aquí se configuran todos los métodos de envío de correo disponibles.
    |
    | Puedes añadir tantos mailers como necesites según el servicio que uses.
    |
    | Laravel soporta distintos transportes:
    | smtp, sendmail, mailgun, ses, postmark, resend, log, array, etc.
    |
    */

    'mailers' => [

        // SMTP (el más común en producción)
        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,

            // Dominio local del servidor de correo
            'local_domain' => env(
                'MAIL_EHLO_DOMAIN',
                parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)
            ),
        ],

        // Amazon SES (servicio de correo de AWS)
        'ses' => [
            'transport' => 'ses',
        ],

        // Postmark (servicio externo de email)
        'postmark' => [
            'transport' => 'postmark',
        ],

        // Resend (servicio moderno de envío de emails)
        'resend' => [
            'transport' => 'resend',
        ],

        // Sendmail (servidor de correo del sistema)
        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        // Log (los emails se guardan en logs en vez de enviarse)
        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        // Array (no envía emails, solo los guarda en memoria)
        'array' => [
            'transport' => 'array',
        ],

        // Failover: intenta varios mailers si uno falla
        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        // Round robin: alterna entre servicios de correo
        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Dirección global de envío
    |--------------------------------------------------------------------------
    |
    | Todos los correos enviados por la aplicación usarán esta dirección
    | como remitente por defecto, salvo que se indique otra.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Laravel')),
    ],

];