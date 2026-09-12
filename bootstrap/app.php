<?php

use App\Http\Middleware\EnsureSupervisor;
use App\Http\Middleware\OfficeMiddleware;
use App\Http\Middleware\UserMiddleware;
use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'office' => OfficeMiddleware::class,
            'user' => UserMiddleware::class,
            'supervisor' => EnsureSupervisor::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
        
        // Trust proxies (Cloudflare, load balancers)
        $middleware->trustProxies(at: '*');
        
        // Exclude payment webhook from CSRF verification
        $middleware->validateCsrfTokens(except: [
            'payment/webhook',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, \Throwable $e) {
            return $request->is('api/*');
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiResponse::error('Unauthenticated.', 401);
            }
        });

        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    collect($e->errors())->flatten()->first() ?: $e->getMessage(),
                    422,
                    null,
                    ['errors' => $e->errors()]
                );
            }
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            if ($e instanceof ValidationException || $e instanceof AuthenticationException) {
                return null;
            }

            $status = $e instanceof HttpException ? $e->getStatusCode() : 500;
            if ($status < 100 || $status > 599) {
                $status = 500;
            }

            if ($status >= 500) {
                report($e);
            }

            $message = ($status >= 500 && ! config('app.debug'))
                ? 'Unable to process this request. Please try again.'
                : ($e->getMessage() ?: 'Unable to process this request. Please try again.');

            return ApiResponse::error($message, $status);
        });
    })->create();
