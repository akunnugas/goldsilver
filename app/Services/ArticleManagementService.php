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

class ArticleManagementService extends Service
{
    /**
     * Ambil data artikel.
     * 
     * @param int $applicationId
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getArticles(int $applicationId, int|null $page = null, int|null $limit = null, array $filter = [], array $sort = []): mixed
    {
        $articles = Article::filterPage($filter)
            ->where('application_id', $applicationId)
            ->sortPage($sort);

        if (isset($page) && isset($limit)) {
            return $articles->paginate($limit, ['*'], 'page', $page);
        }

        return $articles->get();
    }

    /**
     * Ambil data artikel by id
     * 
     * @param int id
     * @return Article
     */
    public static function getArticleById(int $id): Article
    {
        $article = Article::findOrFail($id);

        $article->tags = $article->articleTags?->map(function ($articleTag) {
            return $articleTag->tag?->name;
        })->toArray();

        $article->tags = array_values($article->tags);

        return $article;
    }

    /**
     * Buatkan artikel baru.
     * 
     * @param array $data
     * @return Article
     */
    public static function createArticle($data): Article
    {
        if (!$data['slug']) {
            // Generate slug dari judul artikel
            $data['slug'] = preg_replace('/\s+/', '-', strtolower($data['title']));
        }

        // Cari order terakhir sesuai modul
        $lastOrder = Article::where('application_id', $data['application_id'])->max('order');
        $data['order'] = $lastOrder + 1;

        // validasi slug tidak boleh sama.
        Validator::make($data, [
            'slug' => [
                Rule::unique('pgsql.' . Article::getTableName())
                    ->where('application_id', $data['application_id'])
                    ->where('deleted_at', null)
            ]
        ], [
            'slug.unique' => 'Slug sudah terdaftar'
        ])->validate();

        DB::beginTransaction();

        // Buatkan artikel baru.
        $article = Article::create($data);

        // Jika tags tidak kosong maka insert baru
        if (isset($data['tags'])) {
            foreach ($data['tags'] as $tag) {
                $tagKey = preg_replace('/\s+/', '-', strtolower($tag));
                $newTag = Tag::firstOrCreate(
                    [
                        'key' => $tagKey,
                    ],
                    [
                        'key' => $tagKey,
                        'name' => $tag
                    ]
                );

                ArticlesTag::firstOrCreate(
                    [
                        'tag_id' => $newTag->id,
                        'article_id' => $article->id
                    ],
                );
            }
        }

        // Buat data artikel yang terkait jika ada.
        if (isset($data['related_articles'])) {
            $data['related_articles'] = array_values($data['related_articles']);
            foreach ($data['related_articles'] as $k => $relatedArticle) {
                if (isset($related_article_id)) {
                    $article->relatedArticles()->create([
                        'article_id' => $article->id,
                        'related_article_id' => $relatedArticle['related_article_id'],
                        'order' => $k + 1,
                    ]);
                }
            }
        }

        DB::commit();
        return $article;
    }

    /**
     * Update artikel.
     * 
     * @param int $id
     * @param array $data
     * @return Article
     */
    public static function updateArticle(int $id, array $data = []): Article
    {
        DB::beginTransaction();

        //Update artikel.
        $article = Article::findOrFail($id);

        if (!$data['slug']) {
            // Generate slug dari judul artikel
            $data['slug'] = preg_replace('/\s+/', '-', strtolower($data['title']));
        }

        // validasi slug tidak boleh sama.
        Validator::make($data, [
            'slug' => [
                Rule::unique('pgsql.' . Article::getTableName())
                    ->where('application_id', $data['application_id'])
                    ->where('deleted_at', null)
                    ->ignore($id, 'id')
            ]
        ], [
            'slug.unique' => 'Slug sudah terdaftar'
        ])->validate();

        // Jika tags tidak kosong maka insert baru
        if (isset($data['tags'])) {
            foreach ($data['tags'] as $tag) {
                $tagKey = preg_replace('/\s+/', '-', strtolower($tag));
                $newTag = Tag::firstOrCreate(
                    [
                        'key' => $tagKey,
                    ],
                    [
                        'key' => $tagKey,
                        'name' => Str::ucfirst($tag)
                    ]
                );

                $newArticleTag = ArticlesTag::withTrashed()->firstOrCreate(
                    [
                        'tag_id' => $newTag->id,
                        'article_id' => $article->id
                    ],
                );

                if (isset($newArticleTag->deleted_at)) {
                    $newArticleTag->restore();
                }
            }

            $tagKeys = array_map(function ($value) {
                return preg_replace('/\s+/', '-', strtolower($value));
            }, $data['tags']);

            // Unset tag yang tidak ada di data.
            ArticlesTag::where('article_id', $article->id)
                ->whereHas('tag', function ($query) use ($tagKeys) {
                    $query->whereNotIn('key', $tagKeys);
                })
                ->delete();
        }

        // Update semua data artikel terkait jika ada
        if (isset($data['related_articles'])) {
            $data['related_articles'] = array_values($data['related_articles']);
            foreach ($data['related_articles'] as $k => $relatedArticle) {
                RelatedArticle::where('article_id', $article->id)->updateOrCreate(
                    ['id' => $relatedArticle['id']],
                    [
                        'article_id' => $article->id,
                        'related_article_id' => $relatedArticle['related_article_id'],
                        'order' => $k + 1,
                    ]
                );
            }

            RelatedArticle::whereNotIn('id', array_column($data['related_articles'], 'id'))->delete();
        } else {
            // Jika tidak ada data artikel terkait maka hapus semua data steps.
            RelatedArticle::where('article_id', $article->id)->delete();
        }

        // Update artikel.
        $article->update($data);

        DB::commit();
        return $article;
    }

    /**
     * Publish artikel.
     * 
     * @param int $id
     * @return Article
     */
    public static function publish(int $id): Article
    {
        $article = Article::findOrFail($id);
        $article->update(['is_published' => true]);
        return $article;
    }

    /**
     * Unpublish artikel.
     * 
     * @param int $id
     * @return Article
     */
    public static function unpublish(int $id): Article
    {
        $article = Article::findOrFail($id);
        $article->update(['is_published' => false]);
        return $article;
    }

    /**
     * Hapus artikel.
     * 
     * @param int $id
     * @return void
     */
    public static function deleteArticle(int $id): void
    {
        $article = Article::findOrFail($id);

        // Cek apakah navigasi sudah dipublish.
        if ($article->is_published) {
            throw new \Exception('Artikel tidak bisa dihapus karena sudah dipublish.');
        }

        $article->delete();
    }
}
