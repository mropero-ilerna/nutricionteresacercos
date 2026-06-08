<?php

return [

    /*

    |--------------------------------------------------------------------------
    | Nombre de la aplicación
    |--------------------------------------------------------------------------
    |
    | Este valor es el nombre de la aplicación, que se utilizará cuando el
    | framework necesite colocar el nombre de la aplicación en una notificación o
    | otros elementos de la interfaz de usuario donde se deba mostrar el nombre de la aplicación.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Entorno de la aplicación
    |--------------------------------------------------------------------------
    |
    | Este valor determina el "entorno" en el que se está ejecutando actualmente la aplicación.
    | Esto puede determinar cómo prefiere configurar los diversos servicios que utiliza la aplicación.
    | Se configura en el archivo ".env".
    */

    'env' => env('APP_ENV', 'production'),

   /*

    |--------------------------------------------------------------------------
    | Modo de depuración de la aplicación
    |--------------------------------------------------------------------------
    |
    | Cuando la aplicación está en modo de depuración, se muestran mensajes de error detallados con
    | rastreos de pila para cada error que se produzca en la aplicación.
    | Si está desactivado, se muestra una página de error genérica simple.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL de la aplicación
    |--------------------------------------------------------------------------
    |
    | Esta URL la utiliza la consola para generar correctamente las URL al usar
    | la herramienta de línea de comandos Artisan. Debe configurarla en la raíz de
    | la aplicación para que esté disponible dentro de los comandos de Artisan.
    |
    */

    'url' => env('APP_URL', 'https://nutricionteresacercos-production.up.railway.app'),

    /*
    |--------------------------------------------------------------------------
    | Zona horaria de la aplicación
    |--------------------------------------------------------------------------
    |
    | Aquí se puede especificar la zona horaria predeterminada para la aplicación,
    | que será utilizada por las funciones de fecha y hora de PHP. 
    | La zona horaria está configurada como "UTC" por defecto, ya que es adecuada para la mayoría de los casos de uso.
    |
    */

    'timezone' => 'Europe/Madrid', // o 'America/Mexico_City', etc.

    /*
    |--------------------------------------------------------------------------
    | Configuración regional de la aplicación
    |--------------------------------------------------------------------------
    |
    | La configuración regional de la aplicación determina la configuración regional predeterminada que utilizarán
    | los métodos de traducción/localización de Laravel. Esta opción se puede
    | establecer en cualquier configuración regional para la que se planee tener cadenas de traducción.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Clave de cifrado
    |--------------------------------------------------------------------------
    |
    | Esta clave es utilizada por los servicios de cifrado de Laravel y debe configurarse
    | con una cadena aleatoria de 32 caracteres para garantizar que todos los valores cifrados
    | sean seguros. Se debe realizar este paso antes de desplegar la aplicación.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Controlador del modo de mantenimiento
    |--------------------------------------------------------------------------
    |
    | Estas opciones de configuración determinan el controlador utilizado para determinar y
    | gestionar el estado del "modo de mantenimiento" de Laravel. El controlador "cache" permitirá
    | controlar el modo de mantenimiento en varias máquinas.
    |
    | Controladores compatibles: "file", "cache"

    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
