<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationRolesNavigation extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_role_id' => ['required' => true, 'options' => ApplicationRole::class],
        'navigation_id' => ['required' => true, 'options' => Navigation::class],
    ];

    public function applicationRole()
    {
        return $this->belongsTo(ApplicationRole::class);
    }

    public function navigation()
    {
        return $this->belongsTo(Navigation::class);
    }
}
