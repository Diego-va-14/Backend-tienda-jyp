<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Trait ApiResponse
 *
 * Proporciona métodos para respuestas JSON consistentes en toda la API.
 * Implementa el patrón estándar: { status, message, data, errors }
 */
trait ApiResponse
{
    /**
     * Respuesta exitosa.
     *
     * @param mixed $data Datos a retornar
     * @param string $message Mensaje personalizado
     * @param int $code Código HTTP
     * @return JsonResponse
     */
    protected function successResponse($data = null, $message = 'OK', $code = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Respuesta de error.
     *
     * @param string $message Mensaje de error
     * @param array $errors Detalles de errores
     * @param int $code Código HTTP
     * @return JsonResponse
     */
    protected function errorResponse($message = 'Error', $errors = [], $code = 400): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }

    /**
     * Recurso creado exitosamente (201).
     *
     * @param mixed $data Datos del recurso creado
     * @param string $message Mensaje personalizado
     * @return JsonResponse
     */
    protected function createdResponse($data, $message = 'Recurso creado exitosamente'): JsonResponse
    {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Recurso no encontrado (404).
     *
     * @param string $message Mensaje personalizado
     * @return JsonResponse
     */
    protected function notFoundResponse($message = 'Recurso no encontrado'): JsonResponse
    {
        return $this->errorResponse($message, [], 404);
    }

    /**
     * No autorizado (403).
     *
     * @param string $message Mensaje personalizado
     * @return JsonResponse
     */
    protected function unauthorizedResponse($message = 'No tienes permiso para realizar esta acción'): JsonResponse
    {
        return $this->errorResponse($message, [], 403);
    }

    /**
     * No validado (422).
     *
     * @param array $errors Errores de validación
     * @param string $message Mensaje personalizado
     * @return JsonResponse
     */
    protected function validationErrorResponse($errors, $message = 'Errores de validación'): JsonResponse
    {
        return $this->errorResponse($message, $errors, 422);
    }
}
