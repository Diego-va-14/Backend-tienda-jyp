<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

/**
 * ProfileController
 * Gestiona las operaciones de perfil del usuario autenticado.
 *
 * @group Perfil
 */
class ProfileController extends Controller
{
    use ApiResponse;

    /**
     * Constructor - Aplica middleware de autenticación.
     */
    public function __construct()
    {
        /** @var mixed $middleware */
        $this->middleware('auth:sanctum');
    }

    /**
     * Obtener perfil del usuario autenticado.
     *
     * GET /api/profile
     *
     * @return JsonResponse
     */
    public function show(): JsonResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = auth()->user();

            return $this->successResponse([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'rol' => $user->rol,
                'created_at' => $user->created_at,
            ], 'Perfil obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener perfil', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar perfil del usuario.
     *
     * PUT /api/profile/update
     *
     * @param UpdateProfileRequest $request
     * @return JsonResponse
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = auth()->user();

            // Actualizar solo los campos enviados
            if ($request->has('name')) {
                $user->name = $request->name;
            }
            if ($request->has('email')) {
                $user->email = $request->email;
            }

            $user->save();

            return $this->successResponse([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'rol' => $user->rol,
            ], 'Perfil actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al actualizar perfil', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Cambiar contraseña del usuario.
     *
     * PUT /api/profile/change-password
     *
     * @param ChangePasswordRequest $request
     * @return JsonResponse
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = auth()->user();

            // Actualizar contraseña
            $user->password = Hash::make($request->new_password);
            $user->save();

            // Revocar todos los tokens existentes
            $user->tokens()->delete();

            return $this->successResponse(null, 'Contraseña cambiada exitosamente. Por favor, inicia sesión nuevamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al cambiar contraseña', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtener compras del usuario autenticado.
     *
     * GET /api/orders
     *
     * @return JsonResponse
     */
    public function myOrders(): JsonResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = auth()->user();
            $orders = $user->orders()
                ->with('user')
                ->latest()
                ->get();

            return $this->successResponse($orders, 'Compras obtenidas exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener compras', ['error' => $e->getMessage()], 500);
        }
    }
}
