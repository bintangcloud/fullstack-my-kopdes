<?php

// Tangkap fatal error PHP agar tidak mengembalikan respons kosong tanpa pesan
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: application/json');
        }
        echo json_encode([
            'fatal_error' => $error['message'],
            'file' => basename($error['file']) . ':' . $error['line'],
        ]);
    }
});

// Normalisasi SCRIPT_NAME agar Laravel tidak memangkas prefix '/api' dari URL
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

// Siapkan direktori sementara (/tmp) saat berjalan di serverless Vercel (filesystem read-only)
$vercelDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/testing',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];
foreach ($vercelDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

$vercelEnvDefaults = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_CONFIG_CACHE' => '/tmp/bootstrap/cache/config.php',
    'APP_EVENTS_CACHE' => '/tmp/bootstrap/cache/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/bootstrap/cache/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/bootstrap/cache/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/bootstrap/cache/services.php',
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'cookie',
    'LOG_CHANNEL' => 'stderr',
];

foreach ($vercelEnvDefaults as $key => $value) {
    if (getenv($key) === false || getenv($key) === '') {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

$autoload = __DIR__ . '/../backend-ecommerce/vendor/autoload.php';
if (!file_exists($autoload)) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'error' => 'Laravel vendor/autoload.php tidak ditemukan di bundle Vercel',
        'checked_path' => $autoload,
        'root_vendor_exists' => file_exists(__DIR__ . '/../vendor/autoload.php'),
    ]);
    exit;
}

try {
    define('LARAVEL_START', microtime(true));

    require $autoload;

    /** @var \Illuminate\Foundation\Application $app */
    $app = require_once __DIR__ . '/../backend-ecommerce/bootstrap/app.php';
    $app->useStoragePath('/tmp/storage');

    $app->handleRequest(\Illuminate\Http\Request::capture());
} catch (\Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'error' => $e->getMessage(),
        'exception' => get_class($e),
        'file' => basename($e->getFile()) . ':' . $e->getLine(),
    ]);
}
