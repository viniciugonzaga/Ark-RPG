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
        // Cookies de modo de tela são lidos/escritos pelo JavaScript
        $middleware->encryptCookies(except: \App\Support\DeviceMode::PLAIN_COOKIES);

        // Versão mobile x web (troca automática das views)
        $middleware->web(append: [
            \App\Http\Middleware\DetectViewMode::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
