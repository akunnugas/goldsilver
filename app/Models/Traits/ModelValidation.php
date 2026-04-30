<?php

namespace App\Models\Traits;

use App\Rules\UniqueWithoutTrashed;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

trait ModelValidation
{
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($data) {
            static::validate($data);
        });
        static::updating(function ($data) {
            static::validate($data);
        });
    }

    /**
     * Get the validation rules that apply to the model.
     *
     * @param array $data
     * @param array $override
     *
     * @return array
     */
    public static function rules($data = [], $override = []): array
    {
        // override method jika ingin mendefinisikan validation rules langsung
        $rules = static::getRules();

        if (!empty($override)) {
            foreach ($override as $k => $v) {
                $rules[$k] = ($v ?? []) + ($rules[$k] ?? []);
            }
        }

        foreach ($rules as $k => $v) {
            $rules[$k] = static::getValidationRules($k, $v, $data);
        }

        return $rules;
    }

    /**
     * Mengubah field attribute menjadi validation rules.
     *
     * @param string $field
     * @param array $props
     * @param array $data
     *
     * @return array
     */
    protected static function getValidationRules($field, $props, $data = []): array
    {
        $rules = [];

        // required
        $rules[] = empty($props['required']) ? 'nullable' : 'required';

        // maxlength
        if (!empty($props['maxlength'])) {
            $rules[] = 'max:' . $props['maxlength'];
        }

        // type
        if (!empty($props['type'])) {
            $type = $props['type'];

            // menggunakan filter email php
            if ($type == 'email') {
                $type .= ':filter';
            }

            $rules[] = $type;
        }

        // options
        if (!empty($props['options'])) {
            if (is_array($props['options'])) {
                $rules[] = Rule::in(array_keys($props['options']));
            } else {
                $rules[] = Rule::exists($props['options'], 'id');
            }
        }

        // in 
        if (!empty($props['in'])) {
            $rules[] = Rule::in($props['in']);
        }

        // unique
        if (!empty($props['unique'])) {
            $rules[] = new UniqueWithoutTrashed(static::class, $field, $data['id'] ?? null);
        }

        // tambahan
        if (!empty($props['validation'])) {
            if (is_string($props['validation'])) {
                $props['validation'] = explode('|', $props['validation']);
            }

            $rules = array_merge($rules, $props['validation']);
        }

        return $rules;
    }

    /**
     * Validasi data.
     *
     * @param mixed $data
     */
    protected static function validate($data)
    {
        // termasuk field hidden
        $hidden = $data->getHidden();
        if (!empty($hidden)) {
            $data->makeVisible($hidden);
        }

        $key = Str::snake(basename(static::class));
        $attributes = Lang::has($key) ? __($key) : [];

        Validator::make($data->toArray(), static::rules($data), [], $attributes)->validate();
    }

    /**
     * Field attributes.
     *
     * @param array $fields
     *
     * @return array
     */
    protected static function getRules($fields = []): array
    {
        // diurutkan berdasarkan fields
        if (!empty($fields)) {
            $rules = [];
            foreach ($fields as $field) {
                $rules[$field] = static::RULES[$field] ?? [];
            }

            return $rules;
        }

        return static::RULES ?? [];
    }
}
