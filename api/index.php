<?php

// Buat folder yang dibutuhkan di /tmp (karena Vercel read-only)
$directories = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/app',
    '/tmp/storage/logs',
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Tampilkan error mentah sementara
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../public/index.php';