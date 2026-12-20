<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Toutes les réponses de l'API ont la même forme :
 * { "success": true|false, "message": "...", "data": ... }
 * Côté Android, on lit donc toujours les mêmes clés.
 */
trait ApiResponse
{
    protected function success(mixed $data = null, string $message = 'Opération réussie', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    protected function error(string $message, int $code = 400, mixed $errors = null): JsonResponse
    {
        $body = ['success' => false, 'message' => $message];
        if ($errors !== null) {
            $body['errors'] = $errors;
        }

        return response()->json($body, $code);
    }
}
