<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Traits\ApiResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

/**
 * AuthController
 * Gestiona la autenticación de usuarios: login, registro y logout.
 *
 * @group Autenticación
 */
class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Registrar un nuevo usuario (cliente).
     *
     * POST /api/auth/register
     *
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            // Crear nuevo usuario con rol 'cliente'
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'rol' => 'cliente',
            ]);

            // Generar token de acceso
            $token = $user->createToken('auth_token')->plainTextToken;

            return $this->createdResponse([
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'rol' => $user->rol,
                ],
            ], 'Usuario registrado exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al registrar usuario', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Autenticar usuario y obtener token.
     *
     * POST /api/auth/login
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            // Buscar usuario por email
            $user = User::where('email', $request->email)->first();

            // Verificar contraseña
            if (!$user || !Hash::check($request->password, $user->password)) {
                return $this->errorResponse('Credenciales inválidas', [], 401);
            }

            // Generar token de acceso
            $token = $user->createToken('auth_token')->plainTextToken;

            return $this->successResponse([
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'rol' => $user->rol,
                ],
            ], 'Login exitoso');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al autenticar', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Cerrar sesión del usuario autenticado.
     *
     * POST /api/auth/logout
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        try {
            // Revocar todos los tokens del usuario
            /** @var \App\Models\User $user */
            $user = auth()->user();
            $user->tokens()->delete();

            return $this->successResponse(null, 'Sesión cerrada exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al cerrar sesión', ['error' => $e->getMessage()], 500);
        }
    }
}
