<?php
declare(strict_types=1);

$rootPath = dirname(__DIR__);

if (!function_exists('load_env_file')) {
    function load_env_file(string $path): void
    {
        if (!file_exists($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
            $name = trim($name);
            $value = trim($value);
            $value = trim($value, "\"'");
            if ($name !== '' && getenv($name) === false) {
                putenv($name . '=' . $value);
                $_ENV[$name] = $value;
            }
        }
    }
}

if (!function_exists('env_value')) {
    function env_value(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);
        return $value === false ? $default : $value;
    }
}

if (!isset($GLOBALS['config']) || !is_array($GLOBALS['config'])) {
    load_env_file($rootPath . '/.env');

    $GLOBALS['config'] = [
        'app_name' => env_value('APP_NAME', 'CloudPress'),
        'app_url' => rtrim((string) env_value('APP_URL', 'http://localhost/cloudpress-native-php/public'), '/'),
        'app_env' => env_value('APP_ENV', 'local'),
        'db' => [
            'host' => env_value('DB_HOST', '127.0.0.1'),
            'port' => env_value('DB_PORT', '3306'),
            'name' => env_value('DB_NAME', 'cloudpress'),
            'user' => env_value('DB_USER', 'root'),
            'pass' => env_value('DB_PASS', ''),
        ],
        'upload_max_size' => (int) env_value('UPLOAD_MAX_SIZE', 2097152),
    ];

    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        ]);
        session_start();
    }
}

return $GLOBALS['config'];
