<?php

namespace App\Models\Knowledgebase;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArticlesTag extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'knowledgebase.articles_tags';

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'tag_id' => ['required' => true, 'options' => Tag::class],
        'article_id' => ['required' => true, 'options' => Article::class],
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
}
