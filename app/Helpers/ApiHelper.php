<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\ModelNotFoundException;

class ApiHelper
{
    /**
     * Make the json response.
     *
     * @param array<mixed> $data
     * @param string|null $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public static function getJsonResponse($data = null, $message = null, $statusCode = 200)
    {
        $message = $message;
        $statusCode = $statusCode;
        $data = $data;

        $response = [
            'status' => $statusCode,
            'message' => $message,
        ];

        if (isset($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Make the error response.
     *
     * @param \Exception $e
     * @return \Illuminate\Http\JsonResponse
     */
    public static function getErrorResponse($e)
    {
        $statusCode = $e->getCode() ? $e->getCode() : 400;

        if ($statusCode >= 590) {
            $statusCode = 590;
        }

        $message = $e->getMessage() ? $e->getMessage() : 'Internal Server Error';

        if ($e instanceof ModelNotFoundException) {
            $statusCode = 404;
            $message = 'Data not found';
        }

        $response = [
            'status' => $statusCode,
            'message' => $message,
        ];

        return response()->json($response, $statusCode);
    }
}
