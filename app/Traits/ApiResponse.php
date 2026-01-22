<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

trait ApiResponse
{
    /**
     * Send a success response.
     * 
     * @param mixed $data
     * @param string $message
     * @param int $httpCode
     * @param string|int|null $appCode Custom application-specific success code
     * @return JsonResponse
     */
    protected function success(
        mixed $data = null,
        string $message = 'Success',
        int $httpCode = Response::HTTP_OK,
        string|int|null $appCode = null
    ): JsonResponse {
        return response()->json([
            'status' => 'success',
            'code' => $appCode ?? $httpCode,
            'message' => $message,
            'data' => $data,
        ], $httpCode);
    }

    /**
     * Send an error response.
     * 
     * @param string $message
     * @param int $httpCode
     * @param string|int|null $appCode Custom application-specific error code (e.g., 'ERR_AUTH_001')
     * @param mixed $errors
     * @return JsonResponse
     */
    protected function error(
        string $message = 'Error',
        int $httpCode = Response::HTTP_INTERNAL_SERVER_ERROR,
        string|int|null $appCode = null,
        mixed $errors = null
    ): JsonResponse {
        return response()->json([
            'status' => 'error',
            'code' => $appCode ?? $httpCode,
            'message' => $message,
            'errors' => $errors,
        ], $httpCode);
    }

    /**
     * Send a validation error response.
     */
    protected function validationError(mixed $errors, string|int|null $appCode = 'VALIDATION_ERROR'): JsonResponse
    {
        return $this->error('Validation failed', Response::HTTP_UNPROCESSABLE_ENTITY, $appCode, $errors);
    }

    /**
     * Send an unauthorized response.
     */
    protected function unauthorized(string $message = 'Unauthenticated', string|int|null $appCode = 'AUTH_UNAUTHORIZED'): JsonResponse
    {
        return $this->error($message, Response::HTTP_UNAUTHORIZED, $appCode);
    }

    /**
     * Send a forbidden response.
     */
    protected function forbidden(string $message = 'Forbidden', string|int|null $appCode = 'AUTH_FORBIDDEN'): JsonResponse
    {
        return $this->error($message, Response::HTTP_FORBIDDEN, $appCode);
    }

    /**
     * Send a not found response.
     */
    protected function notFound(string $message = 'Resource not found', string|int|null $appCode = 'RESOURCE_NOT_FOUND'): JsonResponse
    {
        return $this->error($message, Response::HTTP_NOT_FOUND, $appCode);
    }
}
