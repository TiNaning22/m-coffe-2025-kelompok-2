<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Percayai semua proxy (Railway load balancer) agar HTTPS dan IP terdeteksi benar
        $middleware->trustProxies(at: '*');

        // /login dan /authenticate dipanggil langsung oleh frontend (bukan form Blade),
        // sehingga tidak membawa CSRF token — kecualikan dari verifikasi.
        $middleware->validateCsrfTokens(except: [
            '/login',
            '/authenticate',
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'tenant' => \App\Http\Middleware\ResolveTenant::class,
            'DNS1D' => Milon\Barcode\Facades\DNS1DFacade::class,
            'DNS2D' => Milon\Barcode\Facades\DNS2DFacade::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
    
