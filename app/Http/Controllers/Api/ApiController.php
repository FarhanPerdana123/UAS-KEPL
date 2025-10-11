<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ApiController extends Controller
{
    /**
     * Return a JSON response with proper content type
     */
    protected function jsonResponse($data, $status = 200): JsonResponse
    {
        return response()
            ->json($data, $status, [
                'Content-Type' => 'application/json; charset=utf-8',
                'X-Content-Type-Options' => 'nosniff'
            ]);
    }

    /**
     * Return a success JSON response
     */
    protected function successResponse($message, $data = null, $status = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return $this->jsonResponse($response, $status);
    }

    /**
     * Return an error JSON response
     */
    protected function errorResponse($message, $errors = null, $status = 400): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return $this->jsonResponse($response, $status);
    }
}