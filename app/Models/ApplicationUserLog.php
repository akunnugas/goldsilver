<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplicationUserLog extends Model
{
    const CHECK_STEP = 'check_step';
    const UNCHECK_STEP = 'uncheck_step';
    const CHECK_MANY_STEPS = 'check_many_steps';
    const RESET_NAVIGATION_STEP = 'reset_navigation_step';

    use HasFactory;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_user_id' => ['required' => true, 'options' => ApplicationUser::class],
        'origin' => ['required' => false, 'maxlength' => 255],
        'updated_path' => ['required' => false, 'maxlength' => 255],
        'device' => ['required' => false, 'maxlength' => 255],
        'browser' => ['required' => false, 'maxlength' => 255],
        'browser_version' => ['required' => false, 'maxlength' => 255],
        'platform' => ['required' => false, 'maxlength' => 255],
        'platform_version' => ['required' => false, 'maxlength' => 255],
        'ip_address' => ['required' => false, 'maxlength' => 255],
        'user_agent' => ['required' => false, 'maxlength' => 255],
        'last_action' => ['required' => true, 'maxlength' => 255],
        'act_payload' => ['required' => false],
    ];

    public function applicationUser()
    {
        return $this->belongsTo(ApplicationUser::class);
    }
}
