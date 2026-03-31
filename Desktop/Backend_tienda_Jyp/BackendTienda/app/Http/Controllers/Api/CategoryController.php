<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CategoryController
 * Gestiona las operaciones CRUD de categorías.
 * Solo admins pueden crear, actualizar y eliminar categorías.
 *
 * @group Categorías
 */
class CategoryController extends Controller
{
    use ApiResponse;

    /**
     * Constructor - Aplica middleware de autenticación para crear/actualizar/eliminar.
     */
    public function __construct()
    {
        /** @var mixed $middleware */
        $this->middleware('auth:sanctum')->only(['store', 'update', 'destroy']);
    }

    /**
     * Listar todas las categorías.
     *
     * GET /api/categories
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $categories = Category::withCount('products')
                ->get()
                ->map(fn($category) => [
                    'id' => $category->id,
                    'nombre' => $category->nombre,
                    'productos_count' => $category->products_count,
                    'created_at' => $category->created_at,
                ]);

            return $this->successResponse($categories, 'Categorías obtenidas exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener categorías', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Crear una nueva categoría (Solo Admin).
     *
     * POST /api/categories
     *
     * @param CategoryRequest $request
     * @return JsonResponse
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        // Verificar que el usuario sea admin
        /** @var \App\Models\User $user */
        $user = auth()->user();
        if ($user->rol !== 'admin') {
            return $this->unauthorizedResponse('Solo administradores pueden crear categorías');
        }

        try {
            $category = Category::create($request->validated());

            return $this->createdResponse([
                'id' => $category->id,
                'nombre' => $category->nombre,
                'created_at' => $category->created_at,
            ], 'Categoría creada exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear categoría', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtener una categoría específica con sus productos.
     *
     * GET /api/categories/{id}
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $category = Category::with('products')->find($id);

            if (!$category) {
                return $this->notFoundResponse('Categoría no encontrada');
            }

            return $this->successResponse([
                'id' => $category->id,
                'nombre' => $category->nombre,
                'productos_count' => $category->products->count(),
                'productos' => $category->products->map(fn($p) => [
                    'id' => $p->id,
                    'nombre' => $p->nombre,
                    'precio' => number_format($p->precio, 2),
                ]),
                'created_at' => $category->created_at,
            ], 'Categoría obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener categoría', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar una categoría (Solo Admin).
     *
     * PUT/PATCH /api/categories/{id}
     *
     * @param CategoryRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(CategoryRequest $request, int $id): JsonResponse
    {
        // Verificar que el usuario sea admin
        /** @var \App\Models\User $user */
        $user = auth()->user();
        if ($user->rol !== 'admin') {
            return $this->unauthorizedResponse('Solo administradores pueden actualizar categorías');
        }

        try {
            $category = Category::find($id);

            if (!$category) {
                return $this->notFoundResponse('Categoría no encontrada');
            }

            $category->update($request->validated());

            return $this->successResponse([
                'id' => $category->id,
                'nombre' => $category->nombre,
                'updated_at' => $category->updated_at,
            ], 'Categoría actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al actualizar categoría', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Eliminar una categoría (Solo Admin).
     *
     * DELETE /api/categories/{id}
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
            return $this->unauthorizedResponse('Solo administradores pueden eliminar categorías');
        }

        try {
            $category = Category::find($id);

            if (!$category) {
                return $this->notFoundResponse('Categoría no encontrada');
            }

            // Evitar eliminar categorías con productos asociados
            if ($category->products()->count() > 0) {
                return $this->errorResponse(
                    'No se puede eliminar una categoría con productos asociados',
                    ['productos_count' => $category->products()->count()],
                    409
                );
            }

            $category->delete();

            return $this->successResponse(null, 'Categoría eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al eliminar categoría', ['error' => $e->getMessage()], 500);
        }
    }
}
