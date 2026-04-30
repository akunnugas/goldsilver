<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationUser extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_id' => ['required' => true, 'options' => Application::class],
        'reference_code' => ['required' => true, 'maxlength' => 255],
        'client_id' => ['required' => true, 'options' => ApplicationClient::class],
        'name' => ['required' => true, 'maxlength' => 155],
        'email' => ['required' => true, 'maxlength' => 155],
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function userLogs()
    {
        return $this->hasMany(ApplicationUserLog::class);
    }

    public function userRoles()
    {
        return $this->hasMany(ApplicationUsersRole::class, 'application_user_id', 'id');
    }

    public function client()
    {
        return $this->belongsTo(ApplicationClient::class);
    }
}
