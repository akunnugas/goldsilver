<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationUsersRole extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_user_id' => ['required' => true, 'options' => ApplicationUser::class],
        'role_code' => ['required' => true, 'maxlength' => 100],
    ];

    public function applicationUser()
    {
        return $this->belongsTo(ApplicationUser::class);
    }

    public function stepProgresses()
    {
        return $this->hasMany(StepProgress::class);
    }

    public function baseRole(int $application_id)
    {
        return ApplicationRole::where('application_id', $application_id)
            ->where('role_code', $this->role_code)
            ->first();
    }
}
