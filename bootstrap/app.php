<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, \Illuminate\Http\Request $request) {
            if ($request->is('api/*')) {
                // Handling Validation Exception
                if ($e instanceof \Illuminate\Validation\ValidationException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data yang diberikan tidak valid.',
                        'errors' => $e->errors(),
                    ], 422);
                }

                // Handling Authentication Exception
                if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Anda belum login atau sesi habis. Silakan login kembali.',
                    ], 401);
                }

                // Handling Model Not Found (404)
                if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data tidak ditemukan.',
                    ], 404);
                }

                // Handling Route Not Found (404)
                if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Endpoint tidak ditemukan.',
                    ], 404);
                }

                // General Error
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan pada server.',
                    'detail' => $e->getMessage(), // Only for debug, maybe hide in production
                ], 500);
            }
        });
    })->create();
