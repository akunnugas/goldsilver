<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'name' => ['required' => true, 'maxlength' => 255],
        'application_id' => ['required' => true, 'options' => Application::class],
        'module_code' => ['required' => true, 'maxlength' => 155],
        'base_path' => ['required' => true, 'maxlength' => 255],
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function navigations()
    {
        return $this->hasMany(Navigation::class);
    }

    public static function detailRules()
    {
        return [
            'name' => [
                'required' => true,
                'name' => 'name',
                'label' => 'Nama Modul',
                'placeholder' => 'Masukkan Nama Modul'
            ],
            'module_code' => [
                'required' => true, 'label' => 'Kode Modul',
                'name' => 'module_code',
                'placeholder' => 'Masukkan Kode Modul'
            ],
            'base_path' => [
                'required' => true, 'label' => 'Lokasi Halaman',
                'name' => 'base_path',
                'placeholder' => 'Masukkan Lokasi Halaman',
                'information' => 'Contoh: /gate/menu'
            ],
        ];
    }
}
