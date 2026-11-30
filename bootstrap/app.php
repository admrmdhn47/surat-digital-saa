<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai header reverse proxy (HTTPS) saat berjalan di balik edge Vercel.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Catat ringkasan exception secara aman ke logger FrankenPHP/Vercel di production
        // tanpa mengaktifkan APP_DEBUG dan tanpa mencatat data sensitif (cookie/key/header).
        $exceptions->reportable(function (\Throwable $e): void {
            if (! app()->environment('production')) {
                return;
            }

            try {
                $summary = sprintf(
                    '[Laravel Exception] %s: %s (%s:%d)',
                    $e::class,
                    $e->getMessage(),
                    basename($e->getFile()),
                    $e->getLine()
                );

                if (function_exists('frankenphp_log')) {
                    $level = defined('FRANKENPHP_LOG_LEVEL_ERROR') ? FRANKENPHP_LOG_LEVEL_ERROR : 3;
                    frankenphp_log($summary, $level);
                } else {
                    error_log($summary);
                }
            } catch (\Throwable) {
                // Jangan pernah memicu error baru dari mekanisme logging.
            }
        });
    })->create();
