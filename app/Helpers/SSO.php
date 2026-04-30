<?php

namespace App\Helpers;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Http;

class SSO
{
    protected $url;
    protected $clientId;
    protected $secret;
    protected $redirectUrl;

    public function __construct()
    {
        $this->url = config('app.sso_url');
        $this->clientId = config('app.sso_client_id');
        $this->secret = config('app.sso_secret');
        $this->redirectUrl = config('app.sso_redirect_url');
    }

    public function getAuthorizeURL(string $state = null)
    {
        return $this->getOAuthURL('sessions/authorize', $state);
    }

    /**
     * Membuat URL OAuth.
     *
     * @param string $route
     * @param string|null $state
     * @param bool $noQuery
     * @param string $responseType
     *
     * @return string
     */
    protected function getOAuthURL(
        string $route,
        string $state = null,
        bool $noQuery = false,
        string $responseType = 'code'
    ) {
        $url = $this->url . '/' . $route;

        if (empty($noQuery)) {
            $query = [
                'client_id=' . $this->clientId,
                'response_type=' . $responseType,
                'redirect_uri=' . $this->redirectUrl
            ];

            if ($state) {
                $query[] = 'state=' . $state;
            }

            $url .= '?' . implode('&', $query);
        }

        return $url;
    }

    /**
     * Mendapatkan url google dari sso.
     *
     * @param string|null $state
     * @return string
     */
    public function getGoogleAuthorizeURL(): string
    {
        return $this->getOAuthURL('sessions/google');
    }

    public function loginByEmail(string $email, string $password)
    {
        $response = $this->postSessionAPI('login', [
            'email' => $email,
            'password' => $password,
            'response_type' => 'code'
        ]);

        if (empty($response['code'])) {
            throw new \Exception('Login failed.');
        }

        return $response['code'];
    }

    /**
     * Get API Url SSO.
     *
     * @param $resource
     * @return string
     */
    protected function getAPIURL($resource)
    {
        return $this->getOAuthURL('api/v1/' . $resource, null, true);
    }

    /**
     * Post data ke API SSO.
     *
     * @param string $act
     * @param array $data
     * @return array|null
     */
    public function postSessionAPI(string $act, array $data)
    {
        return $this->postJson(
            $this->getAPIURL('sessions/' . $act),
            $data + [
                'client_id' => $this->clientId,
                'client_secret' => $this->secret
            ]
        );
    }

    /**
     * Membuat URL logout.
     *
     * @return string
     */
    public function getLogoutUrl(): string
    {
        return $this->getOAuthUrl('sessions/logout');
    }

    /**
     * Verifikasi authorization code dan mendapatkan data user.
     *
     * @param string $code
     *
     * @return array|null
     */
    public function verifyCode(string $code): array|null
    {
        return $this->postJson($this->url . '/api/v1/sessions/verify', [
            'code' => $code,
            'client_id' => $this->clientId,
            'client_secret' => $this->secret
        ]);
    }

    /**
     * Post ke API SSO.
     *
     * @param string $url
     * @param array $data
     *
     * @return array|null
     */
    protected function postJson(string $url, array $data)
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, $data);
        $data = $response->json();

        if ($response->failed()) {
            if (empty($data)) {
                throw $response->throw();
            }

            throw new \Exception($data['error_description']);
        }

        return $data;
    }

    /**
     * New instance.
     */
    public static function new()
    {
        return new static();
    }
}
