<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NavModuleRating extends Model
{
    use HasFactory;

    protected $table = 'nav_module_ratings';

    protected $guarded = ['id'];

    protected $casts = [
        'rating_fitur' => 'integer',
        'rating_kemudahan' => 'integer',
        'rating_kenyamanan' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function client()
    {
        return $this->belongsTo(ApplicationClient::class, 'client_id');
    }
}
