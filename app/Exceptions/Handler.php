<?php

namespace App\Exceptions;

use App\Helpers\ApiHelper;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Sentry\Laravel\Integration;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            Integration::captureUnhandledException($e);
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $e)
    {
        // throw exception (custom) hanya sekali
        static $isError = false;

        $rendered = parent::render($request, $e);

        // cek prefix
        if ($request->is('api/v1') || $request->is('api/v1/*')) {
            $error = ApiHelper::getErrorResponse($e);
        }

        if (!empty($error)) {
            if (empty($isError)) {
                $isError = true;

                return $error;
            } else {
                return null;
            }
        }

        return $rendered;
    }
}
