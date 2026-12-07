<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(
            [
                'AdminAuth' => \App\Http\Middleware\AdminAuth::class,
                'Adminredirect' => \App\Http\Middleware\Adminredirect::class,

          
                'TeacherAuth' => \App\Http\Middleware\TeacherAuth::class,
                'TeacherRedirect' => \App\Http\Middleware\TeacherRedirect::class,

            ],
        );
        $middleware->redirectTo(
            guests: 'student/login',
            users: 'student/dashboard'
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
