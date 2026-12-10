<?php

declare(strict_types=1);

$env = static function (string $envKey, string $default = ''): string {
    $envValue = getenv($envKey);

    return ($envValue === false || $envValue === '') ? $default : $envValue;
};

$envSet = static function (string $envKey): bool {
    $envValue = getenv($envKey);

    return $envValue !== false && $envValue !== '';
};

$settings = [
    'app' => [
        'name'   => $env('APP_NAME', 'GameCraft'),
        'env'    => $env('APP_ENV', 'production'),
        'debug'  => filter_var($env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
        'url'    => rtrim($env('APP_URL', ''), '/'),
        'locale' => 'vi',
        'timezone' => 'Asia/Ho_Chi_Minh',
    ],

    'db' => [
        'host'     => $env('DB_HOST', 'db'),
        'port'     => $env('DB_PORT', '3306'),
        'database' => $env('DB_DATABASE', 'gamecraft'),
        'username' => $env('DB_USERNAME', 'root'),
        'password' => $env('DB_PASSWORD', 'root'),
        'charset'  => 'utf8mb4',
    ],

    'session' => [
        'name' => 'gamecraft_session',
    ],

    'upload' => [
        'dir'       => __DIR__ . '/../public/assets/img/items',
        'url'       => '/assets/img/items',
        'max_bytes' => 4 * 1024 * 1024, // 4MB
        'mimes'     => ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'],
    ],

    'pagination' => [
        'per_page' => 12,
    ],
];

$localConfigFile = __DIR__ . '/config.local.php';

if (is_file($localConfigFile)) {
    $local = require $localConfigFile;

    if (is_array($local)) {
        $envKeys = [
            'app' => ['name' => 'APP_NAME', 'env' => 'APP_ENV', 'debug' => 'APP_DEBUG', 'url' => 'APP_URL'],
            'db'  => [
                'host'     => 'DB_HOST',
                'port'     => 'DB_PORT',
                'database' => 'DB_DATABASE',
                'username' => 'DB_USERNAME',
                'password' => 'DB_PASSWORD',
            ],
        ];

        foreach ($envKeys as $section => $keys) {
            foreach ($keys as $configKey => $envName) {
                if (array_key_exists($configKey, $local[$section] ?? []) && !$envSet($envName)) {
                    $settings[$section][$configKey] = $local[$section][$configKey];
                }
            }
        }
    }
}

return $settings;
