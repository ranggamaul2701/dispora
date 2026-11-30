<?php

// Force APP_DEBUG for diagnosing 500
putenv('APP_DEBUG=true');
$_ENV['APP_DEBUG'] = 'true';
$_SERVER['APP_DEBUG'] = 'true';

// Ensure required temporary directories exist in /tmp for Vercel Serverless environment
$storagePath = '/tmp/storage';
$directories = [
    $storagePath . '/framework/views',
    $storagePath . '/framework/cache',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/bootstrap/cache',
    $storagePath . '/logs',
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Copy sqlite database to /tmp for serverless runtime
$sqliteSource = __DIR__ . '/../database/database.sqlite';
$sqliteTarget = '/tmp/database.sqlite';
if (file_exists($sqliteSource) && (!file_exists($sqliteTarget) || filesize($sqliteTarget) === 0)) {
    copy($sqliteSource, $sqliteTarget);
}

// Forward Vercel request to Laravel's public/index.php
require __DIR__ . '/../public/index.php';
