<?php

namespace App\Services;

class Service
{
    public mixed $auth = [];

    private function __construct(array|null $auth = [])
    {
        $this->auth = $auth;
    }

    /**
     * Membuat service baru.
     * 
     * @param array $keys
     * 
     * @return static
     */
    public static function create(array|null $auth = [])
    {
        return new static($auth);
    }
}
