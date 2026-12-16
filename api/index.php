<?php

/**
 * Entry point serverless function untuk Vercel (runtime vercel-php).
 *
 * Filesystem function Vercel bersifat read-only kecuali direktori sementara
 * (sys_get_temp_dir(), umumnya /tmp). Semua default di bawah hanya dipakai
 * bila environment variable terkait belum diset di Project Settings Vercel,
 * sehingga konfigurasi dari dashboard Vercel tetap menjadi prioritas.
 */

$tempPath = rtrim(sys_get_temp_dir(), '/\\');

$deploymentDefaults = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'LOG_CHANNEL' => 'stderr',
    'SESSION_DRIVER' => 'cookie',
    'SESSION_SECURE_COOKIE' => 'true',
    'CACHE_STORE' => 'database',
    'QUEUE_CONNECTION' => 'sync',
    'FILESYSTEM_DISK' => 's3',
    'VIEW_COMPILED_PATH' => $tempPath.'/views',
    'APP_CONFIG_CACHE' => $tempPath.'/config.php',
    'APP_EVENTS_CACHE' => $tempPath.'/events.php',
    'APP_PACKAGES_CACHE' => $tempPath.'/packages.php',
    'APP_ROUTES_CACHE' => $tempPath.'/routes.php',
    'APP_SERVICES_CACHE' => $tempPath.'/services.php',
];

foreach ($deploymentDefaults as $key => $value) {
    if (! isset($_ENV[$key]) && ! isset($_SERVER[$key]) && getenv($key) === false) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

$viewsPath = $_ENV['VIEW_COMPILED_PATH'] ?? $_SERVER['VIEW_COMPILED_PATH'] ?? $deploymentDefaults['VIEW_COMPILED_PATH'];

if (! is_dir($viewsPath)) {
    @mkdir($viewsPath, 0775, true);
}

require __DIR__.'/../public/index.php';
