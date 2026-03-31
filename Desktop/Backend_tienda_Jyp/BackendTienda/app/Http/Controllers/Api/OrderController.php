<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * OrderController
 * Gestiona las órdenes de compra de los usuarios.
 *
 * @group Órdenes
 */
class OrderController extends Controller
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
     * Listar todas las órdenes del usuario autenticado.
     *
     * GET /api/orders
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = auth()->user();
            $orders = $user->orders()
                ->with('user')
                ->latest()
                ->get()
                ->map(fn($order) => [
                    'id' => $order->id,
                    'user_id' => $order->user_id,
                    'total' => number_format($order->total, 2),
                    'estado' => $order->estado,
                    'direccion_envio' => $order->direccion_envio,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ]);

            return $this->successResponse($orders, 'Órdenes obtenidas exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener órdenes', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Crear una nueva orden (Solo Admin).
     *
     * POST /api/orders
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Verificar que el usuario sea admin
        if (auth()->user()->rol !== 'admin') {
            return $this->unauthorizedResponse('Solo administradores pueden crear órdenes manualmente');
        }

        try {
            // Validar datos
            $validated = $request->validate([
                'user_id' => ['required', 'exists:users,id'],
                'total' => ['required', 'numeric', 'min:0.01'],
                'estado' => ['required', 'string', 'in:pendiente,completado,cancelado'],
                'direccion_envio' => ['required', 'string', 'min:5'],
            ]);

            $order = Order::create($validated);

            return $this->createdResponse([
                'id' => $order->id,
                'user_id' => $order->user_id,
                'total' => number_format($order->total, 2),
                'estado' => $order->estado,
                'direccion_envio' => $order->direccion_envio,
                'created_at' => $order->created_at,
            ], 'Orden creada exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear orden', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtener una orden específica.
     *
     * GET /api/orders/{id}
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $order = Order::find($id);

            if (!$order) {
                return $this->notFoundResponse('Orden no encontrada');
            }

            // Verificar que el usuario sea el dueño de la orden o admin
            /** @var \App\Models\User $user */
            $user = auth()->user();
            if ($user->id !== $order->user_id && $user->rol !== 'admin') {
                return $this->unauthorizedResponse('No tienes permiso para ver esta orden');
            }

            return $this->successResponse([
                'id' => $order->id,
                'user_id' => $order->user_id,
                'user' => [
                    'id' => $order->user->id,
                    'name' => $order->user->name,
                    'email' => $order->user->email,
                ],
                'total' => number_format($order->total, 2),
                'estado' => $order->estado,
                'direccion_envio' => $order->direccion_envio,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
            ], 'Orden obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener orden', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar el estado de una orden (Solo Admin).
     *
     * PUT/PATCH /api/orders/{id}
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        // Verificar que el usuario sea admin
        /** @var \App\Models\User $user */
        $user = auth()->user();
        if ($user->rol !== 'admin') {
            return $this->unauthorizedResponse('Solo administradores pueden actualizar órdenes');
        }

        try {
            $order = Order::find($id);

            if (!$order) {
                return $this->notFoundResponse('Orden no encontrada');
            }

            // Validar que solo se actualice el estado y la dirección
            $validated = $request->validate([
                'estado' => ['sometimes', 'string', 'in:pendiente,completado,cancelado'],
                'direccion_envio' => ['sometimes', 'string', 'min:5'],
            ]);

            $order->update($validated);

            return $this->successResponse([
                'id' => $order->id,
                'user_id' => $order->user_id,
                'total' => number_format($order->total, 2),
                'estado' => $order->estado,
                'direccion_envio' => $order->direccion_envio,
                'updated_at' => $order->updated_at,
            ], 'Orden actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al actualizar orden', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Eliminar una orden (Solo Admin).
     *
     * DELETE /api/orders/{id}
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        // Verificar que el usuario sea admin
        /** @var \App\Models\User $user */
        $user = auth()->user();
        if ($user->rol !== 'admin') {
            return $this->unauthorizedResponse('Solo administradores pueden eliminar órdenes');
        }

        try {
            $order = Order::find($id);

            if (!$order) {
                return $this->notFoundResponse('Orden no encontrada');
            }

            $order->delete();

            return $this->successResponse(null, 'Orden eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al eliminar orden', ['error' => $e->getMessage()], 500);
        }
    }
}
