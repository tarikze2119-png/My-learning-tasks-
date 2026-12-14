<?php

use App\Exceptions\EmptyOrderException;
use App\Exceptions\IllegalTransitionException;
use App\Exceptions\OutsideZoneException;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // 1. Validation Failures (422 Unprocessable Content)
        $exceptions->render(function (ValidationException $e, Request $request) {
            $details = [];
            foreach ($e->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $details[] = [
                        'field' => $field,
                        'issue' => $message,
                    ];
                }
            }

            return ApiResponse::error(
                'VALIDATION_FAILED',
                'The request was invalid.',
                $details,
                422
            );
        });

        // 2. Model Not Found (404 Not Found)
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            $modelName = class_basename($e->getModel());
            return ApiResponse::error(
                'NOT_FOUND',
                "The requested {$modelName} does not exist.",
                [],
                404
            );
        });

        // 3. Route / HTTP Not Found (404 Not Found)
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($e->getPrevious() instanceof ModelNotFoundException) {
                return ApiResponse::error(
                    'NOT_FOUND',
                    'The requested resource does not exist.',
                    [],
                    404
                );
            }

            return ApiResponse::error(
                'ROUTE_NOT_FOUND',
                'The requested endpoint does not exist on this server.',
                [],
                404
            );
        });

        // 4. Method Not Allowed (405 Method Not Allowed)
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            return ApiResponse::error(
                'METHOD_NOT_ALLOWED',
                'The HTTP method is not allowed for this endpoint.',
                [],
                405
            );
        });

        // 5. Illegal Status Transition (409 Conflict)
        $exceptions->render(function (IllegalTransitionException $e, Request $request) {
            return ApiResponse::error(
                'ILLEGAL_TRANSITION',
                $e->getMessage(),
                [],
                409
            );
        });

        // 6. Outside Zone Exception (422 Unprocessable Content)
        $exceptions->render(function (OutsideZoneException $e, Request $request) {
            return ApiResponse::error(
                'OUTSIDE_DELIVERY_ZONE',
                $e->getMessage(),
                [['field' => 'area', 'issue' => "Area '{$e->area}' is not a serviceable delivery zone."]],
                422
            );
        });

        // 7. Empty Order Exception (422 Unprocessable Content)
        $exceptions->render(function (EmptyOrderException $e, Request $request) {
            return ApiResponse::error(
                'EMPTY_ORDER',
                $e->getMessage(),
                [['field' => 'lines', 'issue' => 'Order must contain at least one dish line.']],
                422
            );
        });

        // 8. General Unhandled Exceptions (500 Internal Server Error) - REGISTERED LAST
        $exceptions->render(function (Throwable $e, Request $request) {
            if (config('app.debug')) {
                // Return debug information in local development if needed, or structured JSON
                return ApiResponse::error(
                    'INTERNAL_SERVER_ERROR',
                    $e->getMessage() ?: 'An unexpected server error occurred.',
                    [],
                    500
                );
            }

            return ApiResponse::error(
                'INTERNAL_SERVER_ERROR',
                'An unexpected server error occurred. Please contact support.',
                [],
                500
            );
        });
    })->create();
