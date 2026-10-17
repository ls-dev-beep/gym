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
       $middleware->alias([
           'rol' => \App\Http\Middleware\EnsureRole::class,
       ]);
       $middleware->appendToGroup('web', \App\Http\Middleware\PreventBackHistory::class);
       $middleware->appendToGroup('web', \App\Http\Middleware\RedirectIfMustChangePassword::class);
   })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
