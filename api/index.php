<?php

// Normalisasi SCRIPT_NAME agar Laravel tidak memangkas prefix '/api' dari URL
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

// Siapkan direktori sementara (/tmp) saat berjalan di serverless Vercel (filesystem read-only)
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    foreach (['/tmp/views', '/tmp/cache', '/tmp/sessions'] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }
}

// Teruskan seluruh request API ke entry point asli Laravel di backend-ecommerce
require __DIR__ . '/../backend-ecommerce/public/index.php';
