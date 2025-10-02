<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

/**
 * BaseController provides common response methods for authentication controllers
 * 
 * This controller serves as a base class for authentication-related controllers
 * and provides standardized response methods for success and error responses.
 */
class BaseController extends Controller
{
    /**
     * Return a successful JSON response
     *
     * @param mixed $result The data to return
     * @param string $message Success message
     * @param int $code HTTP status code (default: 200)
     * @return JsonResponse
     */
    public function sendResponse($result, string $message, int $code = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'data' => $result,
            'message' => $message,
        ];

        return response()->json($response, $code);
    }

    /**
     * Return an error JSON response
     *
     * @param string $error Error message
     * @param array $errorMessages Additional error details
     * @param int $code HTTP status code (default: 404)
     * @return JsonResponse
     */
    public function sendError(string $error, array $errorMessages = [], int $code = 404): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }
}
