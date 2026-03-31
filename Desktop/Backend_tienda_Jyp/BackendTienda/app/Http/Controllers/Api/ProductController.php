<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ProductController
 * Gestiona las operaciones CRUD de productos.
 * Solo admins pueden crear, actualizar y eliminar productos.
 *
 * @group Productos
 */
class ProductController extends Controller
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
     * Listar todos los productos.
     *
     * GET /api/products
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $products = Product::with('category')
                ->get()
                ->map(fn($product) => [
                    'id' => $product->id,
                    'nombre' => $product->nombre,
                    'descripcion' => $product->descripcion,
                    'precio' => number_format($product->precio, 2),
                    'stock' => $product->stock,
                    'imagen_url' => $product->imagen_url,
                    'categoria_id' => $product->categoria_id,
                    'categoria' => $product->category?->nombre,
                    'created_at' => $product->created_at,
                ]);

            return $this->successResponse($products, 'Productos obtenidos exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener productos', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Crear un nuevo producto (Solo Admin).
     *
     * POST /api/products
     *
     * @param ProductRequest $request
     * @return JsonResponse
     */
    public function store(ProductRequest $request): JsonResponse
    {
        // Verificar que el usuario sea admin
        /** @var \App\Models\User $user */
        $user = auth()->user();
        if ($user->rol !== 'admin') {
            return $this->unauthorizedResponse('Solo administradores pueden crear productos');
        }

        try {
            $product = Product::create($request->validated());

            return $this->createdResponse([
                'id' => $product->id,
                'nombre' => $product->nombre,
                'descripcion' => $product->descripcion,
                'precio' => number_format($product->precio, 2),
                'stock' => $product->stock,
                'imagen_url' => $product->imagen_url,
                'categoria_id' => $product->categoria_id,
                'created_at' => $product->created_at,
            ], 'Producto creado exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear producto', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtener un producto específico.
     *
     * GET /api/products/{id}
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $product = Product::with('category')->find($id);

            if (!$product) {
                return $this->notFoundResponse('Producto no encontrado');
            }

            return $this->successResponse([
                'id' => $product->id,
                'nombre' => $product->nombre,
                'descripcion' => $product->descripcion,
                'precio' => number_format($product->precio, 2),
                'stock' => $product->stock,
                'imagen_url' => $product->imagen_url,
                'categoria_id' => $product->categoria_id,
                'categoria' => $product->category?->nombre,
                'created_at' => $product->created_at,
            ], 'Producto obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener producto', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar un producto (Solo Admin).
     *
     * PUT/PATCH /api/products/{id}
     *
     * @param ProductRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(ProductRequest $request, int $id): JsonResponse
    {
        // Verificar que el usuario sea admin
        /** @var \App\Models\User $user */
        $user = auth()->user();
        if ($user->rol !== 'admin') {
            return $this->unauthorizedResponse('Solo administradores pueden actualizar productos');
        }

        try {
            $product = Product::find($id);

            if (!$product) {
                return $this->notFoundResponse('Producto no encontrado');
            }

            $product->update($request->validated());

            return $this->successResponse([
                'id' => $product->id,
                'nombre' => $product->nombre,
                'descripcion' => $product->descripcion,
                'precio' => number_format($product->precio, 2),
                'stock' => $product->stock,
                'imagen_url' => $product->imagen_url,
                'categoria_id' => $product->categoria_id,
                'updated_at' => $product->updated_at,
            ], 'Producto actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al actualizar producto', ['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Eliminar un producto (Solo Admin).
     *
     * DELETE /api/products/{id}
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
            return $this->unauthorizedResponse('Solo administradores pueden eliminar productos');
        }

        try {
            $product = Product::find($id);

            if (!$product) {
                return $this->notFoundResponse('Producto no encontrado');
            }

            $product->delete();

            return $this->successResponse(null, 'Producto eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al eliminar producto', ['error' => $e->getMessage()], 500);
        }
    }
}
