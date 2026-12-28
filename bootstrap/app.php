<?php

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$isDatabaseConnectionFailure = static function (Throwable $exception): bool {
    $needles = [
        '[2002]', '[2006]', '[2013]',
        'Connection refused', 'Connection timed out', 'No such file or directory',
        'Lost connection', 'Too many connections', 'server has gone away',
    ];

    for ($current = $exception; $current !== null; $current = $current->getPrevious()) {
        if (! $current instanceof PDOException && ! $current instanceof QueryException) {
            continue;
        }

        foreach ($needles as $needle) {
            if (stripos($current->getMessage(), $needle) !== false) {
                return true;
            }
        }
    }

    return false;
};

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) use ($isDatabaseConnectionFailure): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Base de données injoignable : page 503 soignée, jamais la trace technique.
        $exceptions->render(function (PDOException $exception, Request $request) use ($isDatabaseConnectionFailure) {
            if (! $isDatabaseConnectionFailure($exception)) {
                return null;
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Service momentanément indisponible.'], 503);
            }

            return response()->view('errors.503', [], 503);
        });
    })->create();
