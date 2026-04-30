<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationPermission extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_id' => ['required' => true, 'options' => Application::class],
        'user_id' => ['required' => true, 'options' => User::class],
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function navigations()
    {
        return $this->hasMany(Navigation::class, 'application_role_id', 'id');
    }
}
