<?php

namespace App\Models\Knowledgebase;

use App\Models\Application;
use App\Models\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'knowledgebase.articles';

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'application_id' => ['required' => true, 'options' => Application::class],
        'slug' => ['required' => true, 'maxlength' => 100],
        'title' => ['required' => true, 'maxlength' => 100],
        'description' => ['required' => false, 'maxlength' => 255],
        'order' => ['required' => true, 'type' => 'integer'],
        'content' => ['required' => false]
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function articleTags()
    {
        return $this->hasMany(ArticlesTag::class);
    }

    public function relatedArticles()
    {
        return $this->hasMany(RelatedArticle::class);
    }

    public static function detailRules()
    {
        return [
            'title' => [
                'required' => true,
                'name' => 'title',
                'label' => 'Judul Artikel',
                'placeholder' => 'Masukkan Judul Artikel'
            ],
            'slug' => [
                'required' => false,
                'name' => 'slug',
                'label' => 'Slug Artikel',
                'placeholder' => 'Masukkan Slug',
                // 'information' => 'Jika dikosongkan maka akan digenerate otomatis oleh sistem'
            ],
            'description' => [
                'required' => false,
                'name' => 'description',
                'label' => 'Deskripsi Artikel',
                'placeholder' => 'Masukkan Deskripsi Artikel'
            ],
            'tags' => [
                'required' => false,
                'name' => 'tags',
                'label' => 'Tag Artikel',
                'type' => 'select2-tag',
                'options' => [],
                'placeholder' => 'Masukkan tag artikel',
            ],
        ];
    }
}
