<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Log full exception details with context (URL, method, authenticated user)
        // so production failures are diagnosable without leaking stack traces to users.
        $exceptions->reportable(function (Throwable $e): void {
            Log::error('Unhandled exception: '.$e->getMessage(), [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'user_id' => optional(request()->user())->id,
                'trace' => $e->getTraceAsString(),
            ]);
        });

        // API/JSON requests always receive structured JSON error responses with the
        // matching HTTP status code and no leaked stack traces.
        $exceptions->renderable(function (Throwable $e, Request $request): ?Response {
            if (! ($request->expectsJson() || $request->is('api/*'))) {
                return null;
            }

            $status = $e instanceof HttpExceptionInterface
                ? $e->getStatusCode()
                : 500;

            return response()->json([
                'message' => $e->getMessage() ?: (Response::$statusTexts[$status] ?? 'Server Error'),
                'status' => $status,
            ], $status);
        });
    })->create();
