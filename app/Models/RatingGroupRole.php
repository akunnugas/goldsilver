<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RatingGroupRole extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'rating_group_role';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'is_override' => 'boolean',
    ];
}
