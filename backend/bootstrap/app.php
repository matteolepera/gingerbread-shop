<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Il backend è solo un'API: ogni errore è in JSON, mai una pagina HTML.
        $exceptions->shouldRenderJsonWhen(fn (): bool => true);

        // Il messaggio predefinito rivela il nome del modello, per esempio App\Models\Product.
        $exceptions->render(fn (NotFoundHttpException $e): JsonResponse => response()->json([
            'message' => 'Risorsa non trovata.',
        ], 404));
    })->create();
