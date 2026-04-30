<?php

namespace App\Models\Knowledgebase;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class TableOfContentsArticle extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'knowledgebase.table_of_contents_posts';

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'table_of_content_id' => ['required' => true, 'options' => TableOfContent::class],
        'article_id' => ['required' => true, 'options' => Article::class],
        'order' => ['required' => false, 'type' => 'integer'],
    ];

    public function tableOfContent()
    {
        return $this->belongsTo(TableOfContent::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
