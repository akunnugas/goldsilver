<?php

namespace App\Models\Knowledgebase;

use App\Models\Application;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TableOfContent extends Model
{
    use HasFactory;

    protected $table = 'knowledgebase.table_of_contents';

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_id' => ['required' => true, 'options' => Application::class],
        'slug' => ['required' => true, 'maxlength' => 100],
        'title' => ['required' => true, 'maxlength' => 100],
        'description' => ['required' => false, 'maxlength' => 255],
        'descendant' => ['required' => true, 'maxlength' => 255],
        'level' => ['required' => true, 'type' => 'integer'],
        'parent_id' => ['required' => false, 'type' => 'integer', 'options' => TableOfContent::class],
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function tableOfContentArticles()
    {
        return $this->hasMany(TableOfContentsArticle::class);
    }

    public static function detailRules()
    {
        return [
            'title' => [
                'required' => true,
                'name' => 'title',
                'label' => 'Judul Daftar Isi',
                'placeholder' => 'Masukkan Judul Daftar Isi'
            ],
            'description' => [
                'required' => false,
                'name' => 'description',
                'type' => 'textarea',
                'label' => 'Deskripsi Daftar Isi',
                'placeholder' => 'Masukkan Deskripsi Daftar Isi'
            ]
        ];
    }
}
