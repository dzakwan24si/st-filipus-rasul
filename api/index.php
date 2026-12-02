<?php

// Prepare writable /tmp/storage directories on Vercel serverless runtime
$storagePath = $_ENV['LARAVEL_STORAGE_PATH']
    ?? $_SERVER['LARAVEL_STORAGE_PATH']
    ?? $_ENV['APP_STORAGE']
    ?? $_SERVER['APP_STORAGE']
    ?? '/tmp/storage';

$directories = [
    $storagePath . '/app/public',
    $storagePath . '/fonts',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
];

foreach ($directories as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

require __DIR__ . '/../public/index.php';
