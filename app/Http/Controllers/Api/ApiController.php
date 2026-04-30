<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiHelper;
use App\Http\Controllers\Controller;
use stdClass;

class ApiController extends Controller
{
    /**
     * @var array|null
     */
    public $data = null;

    /**
     * @var string|null
     */
    public $message = null;

    /**
     * @var int|null
     */
    public $statusCode = null;


    /**
     * Mendapatkan data user autentikasi.
     */
    public function auth()
    {
        return request()->auth;
    }

    /**
     * Get the json response.
     *
     * @param array<mixed> $data
     * @param string|null $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public function getJsonResponse($data = null, $message = null, $statusCode = 200)
    {
        return ApiHelper::getJsonResponse(
            data: $this->data ?? $data,
            message: $this->message ?? $message,
            statusCode: $this->statusCode ?? $statusCode
        );
    }

    /**
     * Get the error response.
     *
     * @param \Exception $e
     * @return \Illuminate\Http\JsonResponse
     */
    public static function getErrorResponse($e)
    {
        ApiHelper::getErrorResponse($e);
    }

    /**
     * Get page and limit from pagination request
     *
     * @param \Illuminate\Http\Request $request
     * @return object
     */
    public static function getPaginationRequest($request)
    {
        $page = (int)$request->page;
        if (empty($page) || $page < 0) {
            $page = 1;
        }

        $limit = (int)$request->limit;
        if (empty($limit) || $limit < 0) {
            $limit = 10;
        }
        if ($limit > 100) {
            $limit = 100;
        }

        $pagination = new stdClass;
        $pagination->page = $page;
        $pagination->limit = $limit;

        return $pagination;
    }
}
