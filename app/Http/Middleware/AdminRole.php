<?php

namespace App\Http\Middleware;

use App\Helpers\SSO;
use App\Models\User;
use App\Services\SessionManagementService;
use Closure;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminRole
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
        if (
            !$user->role === User::ROLE_SUPERADMIN || !$user->role === User::ROLE_ADMIN
        ) {
            throw new ModelNotFoundException();
        }

        if ($user->role === User::ROLE_SUPERADMIN) {
            if (!isset($activeApplication)) {
                return redirect()->route('panel.home');
            }
        }

        // Cek hak akses aplikasi, jika tidak ada maka logout
        $permission = $user->applicationPermissions()->where('application_id', $activeApplication?->id)->first();
        // Jika perizinan aplikasi tidak ditemukan dan user bukan superadmin, maka logout
        if (!isset($permission) && $user->role !== User::ROLE_SUPERADMIN) {
            // Hapus session
            SessionManagementService::unsetApplicationSession();
            redirect()->away(SSO::new()->getLogoutURL());
        }
        return $next($request);
    }
}
