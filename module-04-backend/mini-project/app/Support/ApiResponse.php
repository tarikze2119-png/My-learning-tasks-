<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ApiResponse
{
    /**
     * Return a standard successful JSON response.
     */
    public static function ok(mixed $data = null, int $status = 200, array $headers = []): JsonResponse
    {
        $payload = is_array($data) && array_key_exists('data', $data)
            ? $data
            : ['data' => $data];

        return response()->json($payload, $status, $headers);
    }

    /**
     * Return a 201 Created JSON response with optional Location header.
     */
    public static function created(mixed $data = null, ?string $location = null, array $headers = []): JsonResponse
    {
        if ($location !== null) {
            $headers['Location'] = $location;
        }

        $payload = is_array($data) && array_key_exists('data', $data)
            ? $data
            : ['data' => $data];

        return response()->json($payload, 201, $headers);
    }

    /**
     * Return a 204 No Content response.
     */
    public static function noContent(array $headers = []): Response
    {
        return response()->noContent(204, $headers);
    }

    /**
     * Return a standardized error response.
     *
     * @param array<int, array{field?: string, issue: string}> $details
     */
    public static function error(string $code, string $message, array $details = [], int $status = 400): JsonResponse
    {
        $error = [
            'code' => $code,
            'message' => $message,
        ];

        if (!empty($details)) {
            $error['details'] = $details;
        }

        return response()->json(['error' => $error], $status);
    }
}
