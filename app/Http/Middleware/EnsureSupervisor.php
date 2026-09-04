<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSupervisor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->user_type !== 'supervisor' || (int) $user->is_active !== 1) {
            return ApiResponse::error('Access denied. Supervisor account required.', 403);
        }

        return $next($request);
    }
}
