<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StepProgress extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_users_role_id' => ['required' => true, 'options' => ApplicationUsersRole::class],
        'navigation_step_id' => ['required' => true, 'options' => NavigationStep::class],
        'is_done' => ['required' => true, 'type' => 'boolean'],
    ];

    public function usersRole()
    {
        return $this->belongsTo(ApplicationUsersRole::class, 'application_users_role_id', 'id');
    }

    public function navigationStep()
    {
        return $this->belongsTo(NavigationStep::class);
    }
}
