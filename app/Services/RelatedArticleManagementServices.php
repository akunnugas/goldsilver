<?php

namespace App\Services;

use App\Models\Knowledgebase\Article;
use App\Models\Knowledgebase\ArticlesTag;
use App\Models\Knowledgebase\RelatedArticle;
use App\Models\Knowledgebase\Tag;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RelatedArticleManagementServices extends Service
{
    /**
     * Ambil artikel terkait.
     * 
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getRelatedArticles(int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $relatedArticles = RelatedArticle::filterPage($filter)
            ->sortPage($sort)
            ->orderBy('order');

        if (isset($page) && isset($limit)) {
            return $relatedArticles->paginate($limit, ['*'], 'page', $page);
        }

        return $relatedArticles->get();
    }
}
