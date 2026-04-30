<?php

namespace App\Models\Knowledgebase;

use App\Models\ChangelogDetail;
use App\Models\Application;
use App\Models\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Changelog extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'changelogs';

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_id' => ['required' => true, 'options' => Application::class],
        'version' => ['required' => true, 'maxlength' => 50],
        'release_date' => ['required' => true, 'type' => 'date'],
        'description' => ['required' => false],
        'image_overview' => ['required' => false, 'maxlength' => 255],
        'platform' => ['required' => false, 'maxlength' => 50],
        'severity' => ['required' => false, 'maxlength' => 50],
        'locale' => ['required' => false, 'maxlength' => 20],
        'is_published' => ['required' => true, 'type' => 'boolean'],
        'created_by' => ['required' => false, 'options' => User::class],
        'updated_by' => ['required' => false, 'options' => User::class],
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function changelogDetails()
    {
        return $this->hasMany(ChangelogDetail::class);
    }

    public static function detailRules()
    {
        return [
            'version' => [
                'required' => true,
                'name' => 'version',
                'label' => 'Versi',
                'placeholder' => 'Masukkan Versi'
            ],
            'release_date' => [
                'required' => false,
                'name' => 'release_date',
                'label' => 'Tanggal Rilis',
                'placeholder' => 'Masukkan Tanggal Rilis',
                'type' => 'date',
                'validation' => 'date_format:Y-m-d',
            ],
            'image_overview' => [
                'required' => false,
                'name' => 'image_overview',
                'label' => 'Gambar Overview',
                'placeholder' => 'Masukkan Gambar Overview',
                'type' => 'file',
            ],
            'platform' => [
                'required' => false,
                'name' => 'platform',
                'label' => 'Platform',
                'placeholder' => 'Masukkan Platform'
            ],
            'severity' => [
                'required' => false,
                'name' => 'severity',
                'label' => 'Severity',
                'placeholder' => 'Masukkan Severity',
                'type' => 'select',
                'options' => [
                    [
                        'label' => 'Low',
                        'value' => 'low',
                    ],
                    [
                        'label' => 'Medium',
                        'value' => 'medium',
                    ],
                    [
                        'label' => 'High',
                        'value' => 'high',
                    ],
                    [
                        'label' => 'Critical',
                        'value' => 'critical',
                    ],
                ],
            ],
            'locale' => [
                'required' => false,
                'name' => 'locale',
                'label' => 'Locale',
                'placeholder' => 'Masukkan Locale',
            ],
        ];
    }
}