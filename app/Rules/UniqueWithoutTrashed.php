<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueWithoutTrashed implements ValidationRule
{
    /**
     * Create a new rule instance.
     *
     * @param $class
     * @param $field
     * @param $ignoredId
     */
    public function __construct(private $class, private $field = null, private $ignoredId = null)
    {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (
            ($this->class)::where($this->field ?? $attribute, $value)
            ->when($this->ignoredId, function ($query) {
                $query->where('id', '<>', $this->ignoredId);
            })->exists()
        ) {
            $fail('validation.unique')->translate();
        }
    }
}
