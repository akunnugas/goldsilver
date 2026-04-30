<?php

namespace App\Models;

use App\Models\ApplicationRole;
use App\Models\Module;
use App\Casts\PostgresArray;

class ChangelogDetail extends Model
{
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'role_ids' => PostgresArray::class,
    ];

    protected $table = 'changelog_details';
    protected $guarded = ['id'];

    const RULES = [
        'changelog_id' => ['required' => true],
        'module_id' => ['required' => true, 'options' => Module::class],
        'role_ids' => ['required' => false],
        'title' => ['required' => true, 'maxlength' => 255],
        'type' => ['required' => true, 'maxlength' => 50],
        'sort_order' => ['required' => false, 'type' => 'integer'],
        'description' => ['required' => false],
    ];

    public function changelog()
    {
        return $this->belongsTo(\App\Models\Knowledgebase\Changelog::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public static function detailRules(int $applicationId): array
    {
        $modules = Module::where('application_id', $applicationId)
            ->orderBy('name')
            ->get()
            ->map(fn ($m) => ['value' => (string) $m->id, 'label' => $m->name])
            ->values()
            ->toArray();

        $roles = ApplicationRole::where('application_id', $applicationId)
            ->orderBy('name')
            ->get()
            ->map(fn ($r) => ['value' => (string) $r->id, 'label' => $r->name])
            ->values()
            ->toArray();

        return [
            'id' => [
                'required' => false,
                'name' => 'details[][id]',
                'type' => 'hidden',
            ],
            'title' => [
                'required' => true,
                'name' => 'details[][title]',
                'label' => 'Judul detail',
                'placeholder' => 'Judul perubahan',
            ],
            'module_id' => [
                'required' => true,
                'name' => 'details[][module_id]',
                'label' => 'Module',
                'type' => 'select-default',
                'options' => array_merge(
                    [['value' => '', 'label' => 'Pilih module', 'disabled' => true]],
                    $modules
                ),
                'placeholder' => 'Pilih module',
            ],
            'type' => [
                'required' => true,
                'name' => 'details[][type]',
                'label' => 'Tipe',
                'type' => 'select',
                'options' => [
                    ['value' => 'new_feature', 'label' => 'New Feature'],
                    ['value' => 'improvement', 'label' => 'Improvement'],
                    ['value' => 'bug_fix', 'label' => 'Bug Fix'],
                    ['value' => 'security_update', 'label' => 'Security Update'],
                    ['value' => 'deprecation', 'label' => 'Deprecation'],
                ],
                'placeholder' => 'Pilih tipe',
            ],
            'role_ids' => [
                'required' => false,
                'name' => 'details[][role_ids]',
                'label' => 'Role (untuk siapa changelog ini)',
                'type' => 'select2',
                'options' => $roles,
                'placeholder' => 'Pilih role',
            ],
            'description' => [
                'required' => false,
                'name' => 'details[][description]',
                'label' => 'Deskripsi (opsional)',
                'type' => 'tinymce',
                'placeholder' => 'Deskripsi singkat',
            ],
        ];
    }
}