<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\IpUtils;
class Healthz extends Authenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$guards): mixed
    {
        // IP yang diperbolehkan untuk mengakses healthz endpoint
        $allowedIps = ['127.0.0.1', '10.30.0.0/16'];
        $ip = $request->ip();

        foreach ($allowedIps as $allowedIp) {
            if (IpUtils::checkIp($ip, $allowedIp)) {
                return $next($request);
            }
        }

        return redirect()->route('auth');
    }
}
