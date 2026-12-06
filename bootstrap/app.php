<?php

declare(strict_types=1);

use App\Exceptions\BinFrozenException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidStateTransitionException;
use App\Exceptions\QuarantineStockException;
use App\Exceptions\SegregationOfDutiesException;
use App\Exceptions\UnauthorizedWarehouseAccessException;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SetWarehouseContext;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'active.user' => EnsureUserIsActive::class,
            'warehouse.context' => SetWarehouseContext::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api/*') || $request->expectsJson(),
        );

        $auditContext = static function (Request $request): array {
            $warehouseId = $request->hasSession() ? $request->session()->get('current_warehouse_id') : null;

            return [
                'user_id' => $request->user()?->id,
                'warehouse_id' => $warehouseId,
                'url' => $request->fullUrl(),
                'method' => $request->method(),
            ];
        };

        $exceptions->report(function (Throwable $e): void {
            if ($e instanceof DomainException
                || $e instanceof AuthorizationException
                || $e instanceof AccessDeniedHttpException
                || $e instanceof NotFoundHttpException
            ) {
                return;
            }

            $request = request();
            $warehouseId = $request->hasSession() ? $request->session()->get('current_warehouse_id') : null;

            Log::error('Unhandled system exception: '.$e->getMessage(), [
                'exception' => $e::class,
                'user_id' => $request->user()?->id,
                'warehouse_id' => $warehouseId,
                'url' => $request->fullUrl(),
            ]);
        });

        $renderForbidden = static function (Throwable $e, Request $request) use ($auditContext): JsonResponse|Response {
            Log::warning('Authorization / Warehouse access denied: '.$e->getMessage(), $auditContext($request));

            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 403);
            }

            return response()->view('errors.403', ['exception' => $e], 403);
        };

        $renderNotFound = static function (Throwable $e, Request $request): JsonResponse|Response {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Resource not found.'], 404);
            }

            return response()->view('errors.404', ['exception' => $e], 404);
        };

        $renderOperationalDomainError = static function (DomainException $e, Request $request) use ($auditContext): JsonResponse|RedirectResponse {
            Log::warning('Operational domain exception: '.$e->getMessage(), array_merge(
                $auditContext($request),
                ['exception' => $e::class],
            ));

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'error' => class_basename($e),
                ], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        };

        // 403: Warehouse Access, SoD & Authorization
        $exceptions->render(fn (UnauthorizedWarehouseAccessException $e, Request $request) => $renderForbidden($e, $request));
        $exceptions->render(fn (SegregationOfDutiesException $e, Request $request) => $renderForbidden($e, $request));
        $exceptions->render(fn (AuthorizationException $e, Request $request) => $renderForbidden($e, $request));
        $exceptions->render(fn (AccessDeniedHttpException $e, Request $request) => $renderForbidden($e, $request));

        // 404: Missing Documents / Routes
        $exceptions->render(fn (NotFoundHttpException $e, Request $request) => $renderNotFound($e, $request));
        $exceptions->render(fn (ModelNotFoundException $e, Request $request) => $renderNotFound($e, $request));

        // Operational Domain Exceptions (422 JSON or Redirect back with input + error flash)
        $exceptions->render(fn (InsufficientStockException $e, Request $request) => $renderOperationalDomainError($e, $request));
        $exceptions->render(fn (InvalidStateTransitionException $e, Request $request) => $renderOperationalDomainError($e, $request));
        $exceptions->render(fn (QuarantineStockException $e, Request $request) => $renderOperationalDomainError($e, $request));
        $exceptions->render(fn (BinFrozenException $e, Request $request) => $renderOperationalDomainError($e, $request));
        $exceptions->render(fn (DomainException $e, Request $request) => $renderOperationalDomainError($e, $request));
    })->create();
