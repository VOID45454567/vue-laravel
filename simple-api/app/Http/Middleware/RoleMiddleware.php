<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (!auth('sanctum')->check()) {
            return response()->json(
                ['error' => 'Не авторизованн'],
                401
            );
        }

        $user = $request->user('sanctum');
        $allowedRoles = explode('|', $roles);

        if (!in_array($user->role->name, $allowedRoles)) {
            $rolesList = implode(' или ', $allowedRoles);
            return response()->json(
                ['error' => 'Недостаточно прав, доступно только с ролью ' . $rolesList],
                403
            );
        }

        return $next($request);
    }
}
