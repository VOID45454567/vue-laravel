<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\ErrorResource;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            return (new ErrorResource(401, 'не авторизованн'))->toResponse($request);
        }

        return $next($request);
    }
}