<?php

use App\Http\Middleware\ApiLocalization;
use App\Http\Middleware\CheckAccessCodeMiddleware;
use App\Http\Middleware\WebLocalization;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        $middleware->appendToGroup('api', [
            ApiLocalization::class
            // CheckAccessCodeMiddleware::class
        ]);
        $middleware->appendToGroup('web', [
            WebLocalization::class
            // CheckAccessCodeMiddleware::class
        ]);
        // $middleware->prependToGroup('api', [
        //     CheckAccessCodeMiddleware::class,
        //     Test::class
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                return response()->json([
                    'message' => $th->getMessage()
                ], 404);
            }

            // if ($th instanceof BadFunctionCallException) {
            //     return response()->json([
            //         'message' => $th->getMessage()
            //     ], 400);
            // }

            // return response()->json([
            //     'message' => 'something went wrong'
            // ], 400);
        });





        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
