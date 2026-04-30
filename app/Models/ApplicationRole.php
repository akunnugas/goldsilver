<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationRole extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'name' => ['required' => true, 'maxlength' => 255],
        'role_code' => ['required' => true, 'maxlength' => 50],
        'application_id' => ['required' => true, 'options' => Application::class],
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function applicationRolesNavigations()
    {
        return $this->hasMany(ApplicationRolesNavigation::class);
    }

    public static function detailRules()
    {

        return [
            'name' => [
                'required' => true,
                'name' => 'name',
                'label' => 'Nama Role',
                'placeholder' => 'Masukkan Nama Role'
            ],
            'role_code' => [
                'required' => true, 'label' => 'Kode Role',
                'name' => 'role_code',
                'placeholder' => 'Masukkan Kode Role',
                'information' => 'Kode role harus disesuaikan dengan kode role yang ada di aplikasi yang terintegrasi'
            ],
        ];
    }
}
