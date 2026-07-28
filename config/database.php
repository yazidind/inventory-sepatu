<?php

use Illuminate\Support\Str;

$host = env('DB_HOST', 'ep-misty-sunset-aof6fnhh.c-2.ap-southeast-1.aws.neon.tech');
$endpointId = env('DB_ENDPOINT_ID');
if (! $endpointId && str_contains($host, '.neon.tech')) {
    $endpointId = explode('.', $host)[0];
}

$sslMode = env('DB_SSLMODE', 'require');
if ($endpointId && ! str_contains($sslMode, 'options=')) {
    $sslMode .= ";options='endpoint={$endpointId}'";
}

return [
    'default' => env('DB_CONNECTION', 'pgsql'),
    'connections' => [
        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],
        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'ep-misty-sunset-aof6fnhh.c-2.ap-southeast-1.aws.neon.tech'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'neondb'),
            'username' => env('DB_USERNAME', 'neondb_owner'),
            'password' => env('DB_PASSWORD', 'npg_9HVAeoBz4rXO'),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => $sslMode,
            'channel_binding' => env('DB_CHANNEL_BINDING'),
        ],
    ],
    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],
    'redis' => [
        'client' => env('REDIS_CLIENT', 'phpredis'),
        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
        ],
    ],
];
