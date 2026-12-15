<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (
            Throwable $e,
            Request $request
        ) {
            // Jangan mengubah penanganan validasi.
            if (
                $e instanceof ValidationException ||
                $e instanceof AuthenticationException
            ) {
                return null;
            }

            // Session atau CSRF token kedaluwarsa.
            if ($e instanceof TokenMismatchException) {
                return response()->view('errors.419', [], 419);
            }

            // Pengguna tidak memiliki hak akses.
            if ($e instanceof AuthorizationException) {
                return response()->view('errors.403', [], 403);
            }

            // Data model tidak ditemukan.
            if ($e instanceof ModelNotFoundException) {
                return response()->view('errors.404', [], 404);
            }

            // HTTP errors.
            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();

                if ($status === 403) {
                    return response()->view('errors.403', [], 403);
                }

                if ($status === 404) {
                    return response()->view('errors.404', [], 404);
                }

                if ($status === 419) {
                    return response()->view('errors.419', [], 419);
                }

                if ($status >= 500) {
                    return response()->view('errors.500', [], 500);
                }

                return null;
            }

            // Kesalahan server lainnya.
            return response()->view('errors.500', [], 500);
        });

    })->create();
