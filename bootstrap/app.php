<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

/*
|--------------------------------------------------------------------------
| Bootstrap the Laravel Application (Laravel 12 style)
|--------------------------------------------------------------------------
| Este archivo crea y configura la instancia de la aplicación. Está basado
| en el esqueleto oficial de Laravel 11/12.
*/

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Puedes añadir middlewares globales aquí si lo necesitas.
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Configura el manejo de excepciones aquí si lo necesitas.
    })
    ->create();