<?php

namespace App\Http\Middleware;

use App\Services\AuthorizationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiAuthorization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authorization = AuthorizationService::authenticateRequest($request);

        if ($authorization['status'] != Response::HTTP_OK) {
            return response()->json($authorization, $authorization['status']);
        }

        return $next($request);
    }
}
