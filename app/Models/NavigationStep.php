<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class NavigationStep extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'name' => ['required' => true, 'maxlength' => 255],
        'description' => ['required' => false, 'maxlength' => 255],
        'order' => ['required' => false, 'type' => 'integer'],
        'file_url' => ['required' => false, 'maxlength' => 255],
        'path' => ['required' => true, 'maxlength' => 255],
        'navigation_id' => ['required' => true, 'options' => Navigation::class],
    ];

    public static function detailRules(): array
    {
        return [
            'id' => [
                'required' => false,
                'name' => 'steps[][id]',
                'type' => 'hidden',
            ],
            'name' => [
                'required' => true,
                'name' => 'steps[][name]',
                'label' => 'Judul Step',
                'placeholder' => 'Masukkan Judul Step',
            ],
            'path' => [
                'required' => true,
                'name' => 'steps[][path]',
                'label' => 'Lokasi Halaman',
                'placeholder' => 'Masukkan Lokasi Halaman (Contoh: /siakad/list_mahasiswa)',
                'information' => 'Contoh: /siakad/list_mahasiswa'
            ],
            'description' => [
                'required' => false,
                'name' => 'steps[][description]',
                'label' => 'Deskripsi Step',
                'type' => 'textarea',
                'placeholder' => 'Masukkan Deskripsi Step',
            ],
        ];
    }
}
