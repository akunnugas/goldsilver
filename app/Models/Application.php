<?php

namespace App\Models;

use App\Helpers\CMS;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'name' => ['required' => true, 'maxlength' => 255],
        'application_id' => ['required' => true, 'type' => 'uuid', 'unique' => true],
        'application_secret' => ['required' => true, 'maxlength' => 155, 'unique' => true],
        'logo_url' => ['required' => false],
        'cms_sync_service' => ['required' => false],
    ];

    public function applicationUsers()
    {
        return $this->hasMany(ApplicationUser::class);
    }

    public function applicationRoles()
    {
        return $this->hasMany(ApplicationRole::class);
    }

    public function roles()
    {
        return $this->hasMany(ApplicationRole::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public static function detailRules()
    {
        return [
            'name' => [
                'required' => true,
                'name' => 'name',
                'label' => 'Nama Aplikasi',
                'placeholder' => 'Masukkan Nama Aplikasi'
            ],
            'application_secret' => [
                'required' => false, 'label' => 'JWT Secret',
                'name' => 'application_secret',
                'placeholder' => 'Masukkan kunci rahasia aplikasi',
                'information' => 'Jika dikosongkan, maka sistem akan membuatkan JWT Secret secara otomatis.'
            ],
            'cms_sync_service' => [
                'required' => false,
                'label' => 'Servis Sinkronisasi Klien CMS',
                'name' => 'cms_sync_service',
                'type' => 'select',
                'options' => [
                    [
                        'value' => '',
                        'label' => 'Pilih Servis Sinkronisasi Klien CMS',
                        'disabled' => true,
                    ],
                    ...array_map(function ($item, $key) {
                        return [
                            'value' => $key,
                            'label' => $item['name']
                        ];
                    }, CMS::getServices(), array_keys(CMS::getServices()))
                ],
                'placeholder' => 'Pilih Servis Sinkronisasi Klien CMS',
                'information' => 'Jika dikosongkan, maka sistem tidak bisa melakukan sinkronisasi data klien dengan CMS.'
            ],
        ];
    }
}
