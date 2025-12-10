<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\ErrorResource;

class RolesMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            return (new ErrorResource(401, 'Не авторизован'))->toResponse($request);
        }

        if (!$user->hasRole($role)) {
            return (new ErrorResource(403, "Недостаточно прав. Требуется роль: {$role}"))->toResponse($request);
        }

        return $next($request);
    }
}