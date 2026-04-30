<?php

namespace App\Models;

use App\Models\Traits\ModelScope;
use App\Models\Traits\ModelValidation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class Model extends EloquentModel
{
    use HasFactory, ModelValidation, ModelScope;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = ['id'];

    /**
     * Field attributes for model validation.
     *
     * @var array
     */
    const RULES = [];
}
