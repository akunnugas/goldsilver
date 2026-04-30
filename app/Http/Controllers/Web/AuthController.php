<?php

namespace App\Http\Controllers\Web;

use App\Helpers\SSO;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SessionManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        $status = session()->get('status');

        if ($status === 'unauthorize') {
            $authorizeUrl = SSO::new()->getGoogleAuthorizeURL();
            session()->forget('status');
            return view('auth.login', compact('authorizeUrl'));
        } else {
            $authorizeUrl = SSO::new()->getAuthorizeURL() . '&check=1';
            return redirect()->to($authorizeUrl);
        }
    }

    public function login(Request $request)
    {
        $user = $this->validate($request, [
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        try {
            $response = SSO::new()->loginByEmail($user['email'], $user['password']);

            $authorizeUrl = SSO::new()->getAuthorizeURL() . '&token=' . $response;
            return redirect()->to($authorizeUrl);
        } catch (\Exception $e) {
            session()->put('status', 'unauthorize');
            return redirect()->route('auth')->with('error', 'Email atau password yang anda masukkan salah');
        }
    }

    public function sso(Request $request): mixed
    {
        $code = $request->query('code');
        $off = $request->query('off');
        $login = $request->query('login');
        try {
            if ((int) $login === 1) {
                session()->put('status', 'unauthorize');
                return redirect()->route('auth');
            }

            session()->put('status', 'authorize');

            $data = SSO::new()->verifyCode($code);

            // jika off tidak null maka logout
            if (isset($off) && !empty($off)) {
                if ($data['session_id'] != Session::getId()) {
                    $handler = Session::getHandler();
                    if ($handler->read($data['session_id'])) {
                        $handler->destroy($data['session_id']);
                    }

                    // bukan user aktif, anggap seperti api
                    return redirect()->route('auth');
                }

                $this->flushSession();
                return redirect()->route('auth');
            }

            $user = User::where('email', $data['user']['email'])->first();

            if (!isset($user)) {
                session()->put('status', 'unauthorize');
                return redirect()->route('auth')
                    ->with('error', 'Akun anda tidak terdaftar di aplikasi navigasi menu, silakan hubungi admin jika diperlukan.')
                    ->with('data', [
                        ...$data['user'],
                        'is_not_registered' => true,
                    ]);
            }

            $activeApplication = session()->get('active-application');
            Auth::login($user);

            // Jika user bukan super admin maka set session aplikasi pertama
            if (!isset($activeApplication) && !$user->hasRole(User::ROLE_SUPERADMIN)) {
                $firstApplication = $user->applicationPermissions()->first()?->application;
                if (!isset($firstApplication)) {
                    session()->put('status', 'unauthorize');
                    Auth::logout();
                    return redirect()->route('auth')
                        ->with('error', 'Akun anda tidak memiliki akses ke aplikasi manapun, silakan hubungi admin untuk menambahkan akses.')
                        ->with('data', $user);
                }
                SessionManagementService::setApplicationSession($firstApplication->id);
            }

            Session::setId($data['session_id']);

            return redirect('/');
        } catch (\Exception $e) {
            session()->put('status', 'unauthorize');
            return redirect()->route('auth')->with('error', 'Terjadi kesalahan saat login.');
        }
    }

    public function logout()
    {
        $this->flushSession();

        return redirect()->away(SSO::new()->getLogoutURL());
    }

    private function flushSession()
    {
        Auth::logout();
        session()->flush();
    }
}
