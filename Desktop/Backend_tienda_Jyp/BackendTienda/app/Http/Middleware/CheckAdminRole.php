<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckAdminRole Middleware
 *
 * Verifica que el usuario autenticado tenga el rol de 'admin'.
 * Si no es admin, retorna un error 403 Forbidden.
 */
class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el usuario está autenticado
        /** @var \Illuminate\Contracts\Auth\Guard $auth */
        $auth = auth();
        if (!$auth->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No autorizado. Debes estar autenticado',
            ], 401);
        }

        // Verificar si el usuario es admin
        /** @var \App\Models\User $user */
        $user = auth()->user();
        if ($user->rol !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'No tienes permiso para realizar esta acción. Se requiere rol de administrador',
            ], 403);
        }

        return $next($request);
    }
}

