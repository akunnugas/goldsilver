<?php

namespace App\Models\Knowledgebase;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'knowledgebase.tags';

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'key' => ['required' => true, 'maxlength' => 100],
        'name' => ['required' => true, 'maxlength' => 100],
    ];
}
