<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Support\Arr;

class PostgresArray implements CastsAttributes
{
    /**
     * Cast the given value from the database.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function get($model, $key, $value, $attributes)
    {
        // Simple parsing for a basic integer array like {1}
        // This handles cases like: null, {}, {1}, {1,2}
        if (is_null($value) || $value === '{}') {
            return [];
        }

        // Remove the outer braces and split by comma
        $value = trim($value, '{}');
        $array = explode(',', $value);

        // Convert elements to integers if they are numeric, or handle string escaping
        return array_map(function ($item) {
            return is_numeric($item) ? (int) $item : trim($item, '"');
        }, $array);
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function set($model, $key, $value, $attributes)
    {
        // Format the PHP array back into PostgreSQL array syntax (e.g., {1,2,3})
        return '{' . implode(',', Arr::wrap($value)) . '}';
    }
}
