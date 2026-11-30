<?php

// Siapkan direktori writable di /tmp untuk lingkungan serverless Vercel (filesystem utama read-only).
$tmpDirectories = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];

foreach ($tmpDirectories as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Teruskan request ke front controller resmi Laravel.
require __DIR__.'/../public/index.php';
