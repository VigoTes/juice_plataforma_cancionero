<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;

return [

  /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default log channel that gets used when writing
    | messages to the logs. The name specified in this option should match
    | one of the channels defined in the "channels" configuration array.
    |
    */

  'default' => env('LOG_CHANNEL', 'stack'),

  /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log channels for your application. Out of
    | the box, Laravel uses the Monolog PHP logging library. This gives
    | you a variety of powerful log handlers / formatters to utilize.
    |
    | Available Drivers: "single", "daily", "slack", "syslog",
    |                    "errorlog", "monolog",
    |                    "custom", "stack"
    |
    */

  'channels' => [
    'stack' => [
      'driver' => 'stack',
      'channels' => ['single'],
      'ignore_exceptions' => false,
    ],

    'single' => [
      'driver' => 'single',
      'path' => storage_path('logs/laravel.log'),
      'level' => 'debug',
    ],

    'maraclog' => [
      'driver' => 'single',
      'path' => storage_path('logs/marac_logs/maraclog.log'),
      'level' => 'debug',
    ],
    'procesamiento_pj' => [
      'driver' => 'single',
      'path' => storage_path('logs/marac_logs/procesamiento_pj.log'),
      'level' => 'debug',
    ],


    'enviar_correos' => [
      'driver' => 'single',
      'path' => storage_path('logs/marac_logs/enviar_correos.log'),
      'level' => 'debug',
    ],
    'enviar_archivos_drive' => [
      'driver' => 'single',
      'path' => storage_path('logs/marac_logs/enviar_archivos_drive.log'),
      'level' => 'debug',
    ],
    'vision_ai' => [
      'driver' => 'single',
      'path' => storage_path('logs/marac_logs/vision_ai.log'),
      'level' => 'debug',
    ],



    'daily' => [
      'driver' => 'daily',
      'path' => storage_path('logs/laravel.log'),
      'level' => 'debug',
      'days' => 14,
    ],

    'slack' => [
      'driver' => 'slack',
      'url' => env('LOG_SLACK_WEBHOOK_URL'),
      'username' => 'Laravel Log',
      'emoji' => ':boom:',
      'level' => 'critical',
    ],

    'papertrail' => [
      'driver' => 'monolog',
      'level' => 'debug',
      'handler' => SyslogUdpHandler::class,
      'handler_with' => [
        'host' => env('PAPERTRAIL_URL'),
        'port' => env('PAPERTRAIL_PORT'),
      ],
    ],

    'stderr' => [
      'driver' => 'monolog',
      'handler' => StreamHandler::class,
      'formatter' => env('LOG_STDERR_FORMATTER'),
      'with' => [
        'stream' => 'php://stderr',
      ],
    ],

    'syslog' => [
      'driver' => 'syslog',
      'level' => 'debug',
    ],

    'errorlog' => [
      'driver' => 'errorlog',
      'level' => 'debug',
    ],

    'null' => [
      'driver' => 'monolog',
      'handler' => NullHandler::class,
    ],

    'emergency' => [
      'path' => storage_path('logs/laravel.log'),
    ],
  ],

];
