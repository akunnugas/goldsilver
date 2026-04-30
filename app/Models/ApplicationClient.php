<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplicationClient extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_id' => ['required' => true, 'options' => Application::class],
        'code' => ['required' => true, 'maxlength' => 255],
        'name' => ['required' => true, 'maxlength' => 255],
        'url' => ['required' => false, 'maxlength' => 255],
        'is_active' => ['required' => false, 'type' => 'boolean'],
        'sync_from' => ['required' => false, 'maxlength' => 100],
        'pic_of_cs' => ['required' => false],
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
