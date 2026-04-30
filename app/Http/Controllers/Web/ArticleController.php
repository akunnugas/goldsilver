<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Knowledgebase\Article;
use App\Models\Knowledgebase\RelatedArticle;
use App\Services\ArticleManagementService;
use App\Services\RelatedArticleManagementServices;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activeApplication = session()->get('active-application');
        $limit = 10;

        $list = [];
        $list['search'] = request()->query('search');
        $list['search-key'] = request()->query('search-key');

        if (isset($list['search']) && isset($list['search-key'])) {
            $filter = [
                ['key' => [$list['search-key']], 'value' => $list['search']],
            ];
        } else {
            $getAllHeaderFilter = $this->getHeaders();
            $keys = array_map(function ($item) {
                return $item['field'];
            }, $getAllHeaderFilter);

            // Unset author
            unset($keys[2]);

            // perbaiki index
            $keys = array_values($keys);
            $filter = [
                ['key' => $keys, 'value' => $list['search']]
            ];
        }

        $list['data'] = ArticleManagementService::getArticles(
            applicationId: $activeApplication->id,
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['created_at', 'desc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.apps.articles.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activeApplication = session()->get('active-application');

        $rules = Article::detailRules();
        $relatedArticleRules = RelatedArticle::detailRules($activeApplication->id);

        return view('pages.apps.articles.form', compact('rules', 'relatedArticleRules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = Arr::only(Article::rules(), ['title', 'description', 'slug']);

        // Unset required slug
        unset($rules['slug'][0]);

        $data = $this->validate(
            $request,
            $rules
        );

        $data['content'] = $request->input("content");
        $data['tags'] = $request->tags;
        $data['related_articles'] = $request->related_articles;

        // Ambil application id dari session active application
        $data['application_id'] = session()->get('active-application')->id;

        // Ambil created by berdasarkan user login
        $data['created_by'] = auth()->user()->id;

        // Ambil updated by berdasarkan user login
        $data['updated_by'] = auth()->user()->id;

        ArticleManagementService::createArticle($data);

        return redirect()->route('apps.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $activeApplication = session()->get('active-application');

        $rules = Article::detailRules();
        $data = ArticleManagementService::getArticleById($id);
        $relatedArticleRules = RelatedArticle::detailRules($activeApplication->id, $data);

        $relatedArticleData = RelatedArticleManagementServices::getRelatedArticles();

        return view('pages.apps.articles.form', compact('rules', 'data', 'relatedArticleRules', 'relatedArticleData'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = Arr::only(Article::rules(), ['title', 'description', 'slug']);

        // Unset required slug
        unset($rules['slug'][0]);

        $data = $this->validate(
            $request,
            $rules
        );

        $data['content'] = $request->input("content");
        $data['tags'] = $request->tags;
        $data['related_articles'] = $request->related_articles;

        // Ambil application id dari session active application
        $data['application_id'] = session()->get('active-application')->id;

        // Ambil updated by berdasarkan user login
        $data['updated_by'] = auth()->user()->id;

        ArticleManagementService::updateArticle($id, $data);

        return redirect()->route('apps.articles.edit', [$id])
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            ArticleManagementService::deleteArticle($id);

            return redirect()->route('apps.articles.index')
                ->with('success', 'Artikel berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('apps.articles.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Publish the specified resource from storage.
     * 
     * @param string $id
     * @param Request $request
     * @throws ModelNotFoundException
     * @throws \Exception
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(string $id, Request $request)
    {
        try {
            ArticleManagementService::publish($id);

            return redirect()->route('apps.articles.edit', [$id])
                ->with('success', 'Artikel berhasil dipublish.');
        } catch (\Exception $e) {
            return redirect()->route('apps.articles.edit', [$id])
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Unpublish the specified resource from storage.
     * 
     * @param string $id
     * @param Request $request
     * @throws ModelNotFoundException
     * @throws \Exception
     * @return \Illuminate\Http\RedirectResponse
     */
    public function unpublish(string $id, Request $request)
    {
        try {
            ArticleManagementService::unpublish($id);

            return redirect()->route('apps.articles.edit', [$id])
                ->with('success', 'Artikel berhasil diunpublish.');
        } catch (\Exception $e) {
            return redirect()->route('apps.articles.edit', [$id])
                ->with('error', $e->getMessage());
        }
    }

    private function getHeaders()
    {
        return [
            ['field' => 'title', 'label' => 'Nama Artikel', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'description', 'label' => 'Deskripsi', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'name', 'relation' => 'author', 'label' => 'Dibuat Oleh', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'created_at', 'label' => 'Tanggal Dibuat', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ],
            [
                'field' => 'updated_at', 'label' => 'Terakhir Diupdate', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ]
        ];
    }
}
