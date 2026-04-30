<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientModuleRatingSetting extends Model
{
    use HasFactory;

    protected $table = 'client_module_rating_settings';

    protected $guarded = ['id'];

    protected $casts = [
        'is_rating_enabled' => 'boolean',
    ];

    // Relationships
    public function client()
    {
        return $this->belongsTo(ApplicationClient::class, 'client_id');
    }
}
