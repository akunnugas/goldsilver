<?php

namespace App\Models\Knowledgebase;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RelatedArticle extends Model
{
    use HasFactory;

    protected $table = 'knowledgebase.related_articles';

    protected $guarded = [
        'id',
    ];

    const RULES = [
        'article_id' => ['required' => true, 'options' => Article::class],
        'related_article_id' => ['required' => true, 'options' => Article::class],
        'order' => ['required' => false, 'type' => 'integer'],
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public static function detailRules($applicationId, $data = null)
    {
        $articles = Article::where('application_id', $applicationId)
            ->when(isset($data), function ($query) use ($data) {
                $query->whereNot('id', $data->id);
            })
            ->get()
            ->map(function ($item) {
                return [
                    'value' => $item->id,
                    'label' => $item->title
                ];
            })->toArray();

        return [
            'id' => [
                'required' => false,
                'name' => 'related_articles[][id]',
                'type' => 'hidden',
            ],
            'related_article_id' => [
                'required' => true,
                'label' => 'Artikel Terkait',
                'name' => 'related_articles[][related_article_id]',
                'type' => 'select-default',
                'options' => [
                    [
                        'value' => '',
                        'label' => 'Pilih artikel yang terkait dengan artikel ini',
                        'disabled' => true,
                    ],
                    ...$articles
                ],
                'placeholder' => 'Pilih artikel yang terkait dengan artikel ini',
            ],
        ];
    }
}
