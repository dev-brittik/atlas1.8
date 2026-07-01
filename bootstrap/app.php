<?php

use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckRecord;
use App\Http\Middleware\RolePrefix;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role.prefix'      => RolePrefix::class,
            'check.permission' => CheckPermission::class,
            'check.record'     => CheckRecord::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
