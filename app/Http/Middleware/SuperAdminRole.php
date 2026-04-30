<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        $activeApplication = session()->get('active-application');
        if ($user->role !== User::ROLE_SUPERADMIN) {
            throw new ModelNotFoundException();
        }

        if (isset($activeApplication)) {
            return redirect()->route('apps.navigations.index');
        }
        return $next($request);
    }
}
