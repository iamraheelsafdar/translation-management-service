<?php

use App\Helper;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\RequestLogsMiddleware;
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
    ->withCommands()
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'request_logs' => RequestLogsMiddleware::class,
            'auth' => AuthMiddleware::class,
        ]);

        $middleware->api(prepend: [
            RequestLogsMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $exception) {
            $errorResponse = Helper::exceptionResponse($exception);

            return Helper::finalResponse($errorResponse['header_code'], $errorResponse['body']);
        });
    })->create();
