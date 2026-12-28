<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\WebRole; 
use App\Http\Middleware\WebAuth;
use App\Http\Middleware\WebGuest;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'role' => WebRole::class,
            'auth' => WebAuth::class,
            'guest' => WebGuest::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (\Throwable $e) {
            $trace = array_slice(explode("\n", $e->getTraceAsString()), 0, 5);
            error_log(
                'EVENTIQ_ERR: ' . get_class($e) . ': ' . $e->getMessage() .
                ' @ ' . $e->getFile() . ':' . $e->getLine() . "\n" .
                implode("\n", $trace)
            );
            return false;
        });
    })->create();
