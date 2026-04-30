<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Navigation extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'navigation_code' => ['required' => false, 'maxlength' => 255],
        'title' => ['required' => true, 'maxlength' => 255],
        'subtitle' => ['required' => false, 'maxlength' => 255],
        'order' => ['required' => false, 'type' => 'integer'],
        'file_url' => ['required' => false, 'maxlength' => 255],
        'module_id' => ['required' => true, 'options' => Module::class],
        'is_published' => ['required' => true, 'type' => 'boolean'],
        'role_keyword' => ['required' => false],
        'link_knowledgebase' => ['required' => false],
    ];

    public function applicationRolesNavigations()
    {
        return $this->hasMany(ApplicationRolesNavigation::class);
    }

    public function navigationSteps()
    {
        return $this->hasMany(NavigationStep::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Ambil detail rules untuk form.
     * 
     * @param int $applicationId
     * @return array
     */
    public static function detailRules(int $applicationId): array
    {
        $applicationRoles = ApplicationRole::where('application_id', $applicationId)
            ->get()
            ->map(function ($role) {
                return [
                    'value' => $role->id,
                    'label' => $role->name
                ];
            })->toArray();
        $modules = Module::where('application_id', $applicationId)
            ->get()
            ->map(function ($module) {
                return [
                    'value' => $module->id,
                    'label' => $module->name
                ];
            })->toArray();

        return [
            'navigation_code' => [
                'required' => false,
                'name' => 'navigation_code',
                'label' => 'Kode Panduan',
                'placeholder' => 'Masukkan Kode Panduan',
                'information' => 'Kode panduan kerja digunakan sebagai identitas triger aplikasi. Kode panduan kerja harus unik.'
            ],
            'title' => [
                'required' => true,
                'name' => 'title',
                'label' => 'Judul Panduan',
                'placeholder' => 'Masukkan Judul Panduan'
            ],
            'subtitle' => [
                'required' => false,
                'label' => 'Sub Judul',
                'name' => 'subtitle',
                'placeholder' => 'Masukkan Sub Judul Panduan',
            ],
            'file_url' => [
                'required' => false,
                'label' => 'Link Video Tutorial',
                'name' => 'file_url',
                'placeholder' => 'Masukkan Link Video Tutorial',
            ],
            'link_knowledgebase' => [
                'required' => false,
                'label' => 'Link Knowledgebase',
                'name' => 'link_knowledgebase',
                'placeholder' => 'Masukkan Link Knowledgebase',
            ],
            'application_roles' => [
                'required' => false,
                'name' => 'application_roles',
                'label' => 'Role',
                'type' => 'select2',
                'options' => $applicationRoles,
                'placeholder' => 'Cari role pengguna',
                'information' => 'Pilih role pengguna yang dapat melihat panduan kerja ini',
            ],
            'role_keyword' => [
                'required' => false,
                'name' => 'role_keyword',
                'label' => 'Keyword Role',
                'type' => 'select2-tag',
                'options' => [],
                'placeholder' => 'Masukkan keyword role pengguna',
                'information' => 'Masukkan keyword role pengguna yang dapat melihat panduan kerja ini.',
            ],
            'modules' => [
                'required' => false,
                'name' => 'module_id',
                'label' => 'Modul',
                'readonly' => true,
                'type' => 'select',
                'options' => [
                    [
                        'value' => '',
                        'label' => 'Pilih Modul',
                    ],
                    ...$modules
                ]
            ],
        ];
    }
}
