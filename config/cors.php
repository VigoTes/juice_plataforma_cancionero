<?php

return [

  /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

  'paths' => ['api/*'],

  'allowed_methods' => ['*'],

  'allowed_origins' => [
    /* 
    Aquí definimos los domiinios front que se podrán conectaar a nuestra API
    */
    'https://www.devel.ariannalaceados.com',
    'https://www.sistema.ariannalaceados.com',

    'http://laravel.local:8000',
    'http://laravel.local',
    'http://localhost:8000',
    'http://localhost:3000',
    'https://test.maracsoft.pe'
  ],

  'allowed_origins_patterns' => [],

  'allowed_headers' => ['*'],

  'exposed_headers' => false,

  'max_age' => false,

  'supports_credentials' => false,

];
