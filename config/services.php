<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Servicios de terceros
    |--------------------------------------------------------------------------
    |
    | Aquí se almacenan las credenciales de servicios externos
    | como Mailgun, Postmark, AWS, Slack, etc.
    |
    | Este archivo centraliza la configuración de APIs externas.
    |
    */

    // Postmark (servicio de envío de emails)
    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    // Resend (servicio moderno de email API)
    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    // Amazon SES (servicio de correo de AWS)
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Slack (notificaciones a canales de equipo)
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];