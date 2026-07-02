<?php

// Referência: como deve ficar o seu bootstrap/app.php (Laravel 11) depois de
// registrar o middleware "admin" usado nas rotas de exclusão (ver routes/web.php
// e app/Http/Middleware/EnsureUserIsAdmin.php).
//
// Não substitua o seu bootstrap/app.php inteiro por este arquivo — apenas copie
// o bloco withMiddleware(...) para dentro do seu arquivo real, mantendo o resto
// como o Laravel gerou.

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
