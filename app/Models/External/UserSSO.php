<?php

namespace App\Models\External;

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;

class UserSSO extends JsonApiModel
{
    /**
     * Get user sso by id.
     *
     * @param int $id
     * @return RequestException|PromiseInterface|Response|array
     * @throws RequestException
     */
    public static function findById(int $id): RequestException|PromiseInterface|Response|array
    {
        $url = config('app.sso_url') . '/api/v1' . '/users/' . $id;
        $headers = static::headers();

        return static::getRequest($url, $headers)->throw()->json();
    }

    /**
     * Get all SSO users
     *
     * @return RequestException|Response|array
     */
    public static function getUsers()
    {
        $url = config('app.sso_url') . '/api/v1' . '/users';
        $headers = static::headers();

        return static::getRequest($url, $headers)->throw()->json();
    }

    /**
     * Get user sso by email.
     *
     * @param string $email
     * @return RequestException|PromiseInterface|Response|array
     * @throws RequestException
     */
    public static function findUserByEmail(string $email): RequestException|PromiseInterface|Response|array
    {
        $url = config('app.sso_url') . '/api/v1' . '/users?filter[email]=' . $email;
        $headers = static::headers();

        return static::getRequest($url, $headers)->throw()->json();
    }

    /**
     * Create user sso.
     *
     * @param $data
     * @return RequestException|PromiseInterface|Response|array
     * @throws RequestException
     */
    public static function createUser($data): RequestException|PromiseInterface|Response|array
    {
        $url = config('app.sso_url') . '/api/v1' . '/users';
        $headers = static::headers();

        return static::postRequest($url, $headers, $data)->throw()->json();
    }

    /**
     * Update user sso.
     *
     * @param $id
     * @param $data
     * @return RequestException|PromiseInterface|Response|array
     * @throws RequestException
     */
    public static function updateUser($id, $data): RequestException|PromiseInterface|Response|array
    {
        $url = config('app.sso_url') . '/api/v1' . '/users/' . $id;
        $headers = static::headers();

        return static::patchRequest($url, $headers, $data, $id)->throw()->json();
    }

    /**
     * Delete user sso.
     *
     * @param $id
     * @return RequestException|PromiseInterface|Response|null
     * @throws RequestException
     */
    public static function deleteUser($id): RequestException|PromiseInterface|Response|null
    {
        $url = config('app.sso_url') . '/api/v1' . '/users/' . $id;
        $headers = static::headers();

        return static::deleteRequest($url, $headers)->throw()->json();
    }

    /**
     * Get data invitations by email.
     *
     * @param string $email
     * @return RequestException|PromiseInterface|Response|array
     * @throws RequestException
     */
    public static function findInvitationByEmail(string $email): RequestException|PromiseInterface|Response|array
    {
        $url = config('app.sso_url') . '/api/v1' . '/invitations?filter[email]=' . $email;
        $headers = static::headers();

        return static::getRequest($url, $headers)->throw()->json();
    }

    /**
     * Invite user to join cbt via email.
     *
     * @param $data
     * @return RequestException|PromiseInterface|Response|array
     * @throws RequestException
     */
    public static function inviteEmailUser($data): RequestException|PromiseInterface|Response|array
    {
        $url = config('app.sso_url') . '/api/v1' . '/invitations';
        $headers = static::headers();
        $headers['Redirect-Uri'] = config('custom.app.redirect_uri');

        return static::postRequest($url, $headers, $data)->throw()->json();
    }

    /**
     * Re-invite user to join cbt via email using id invitation.
     *
     * @param $id
     * @param $data
     * @return RequestException|PromiseInterface|Response|array
     * @throws RequestException
     */
    public static function reInviteEmailUser($id, $data): RequestException|PromiseInterface|Response|array
    {
        $url = config('app.sso_url') . '/api/v1' . '/invitations/' . $id;
        $headers = static::headers();
        $headers['Redirect-Uri'] = config('custom.app.redirect_uri');

        return static::patchRequest($url, $headers, $data, $id)->throw()->json();
    }

    /**
     * Headers for API request.
     *
     * @return array
     */
    private static function headers(): array
    {
        return [
            'Client-Id' => config('app.sso_client_id'),
            'Client-Secret' => config('app.sso_secret'),
            'Content-Type' => 'application/json',
        ];
    }
}
