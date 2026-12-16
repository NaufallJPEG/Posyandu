<?php

// Vercel serverless entrypoint for Laravel.
// NOTE: Vercel filesystem is read-only except /tmp. SQLite is copied to /tmp on cold start.
$tmpDb = '/tmp/database.sqlite';
$srcDb = __DIR__ . '/../database/database.sqlite';

if (!file_exists($tmpDb) && file_exists($srcDb)) {
    @copy($srcDb, $tmpDb);
}

// Point Laravel to writable temp dirs
$_ENV['APP_STORAGE'] = '/tmp/storage';
$_SERVER['APP_STORAGE'] = '/tmp/storage';
putenv('APP_STORAGE=/tmp/storage');

$dirs = [
    '/tmp/storage',
    '/tmp/storage/app/public',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Use /tmp sqlite if present
if (file_exists($tmpDb)) {
    $_ENV['DB_DATABASE'] = $tmpDb;
    $_SERVER['DB_DATABASE'] = $tmpDb;
    putenv('DB_DATABASE=' . $tmpDb);
}

require __DIR__ . '/../public/index.php';
