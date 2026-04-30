<?php

namespace App\Services;

use App\Models\Knowledgebase\Article;
use App\Models\Knowledgebase\TableOfContent;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use League\CommonMark\Extension\TableOfContents\Node\TableOfContents;

class TableOfContentManagementService extends Service
{
    /**
     * Ambil data daftar isi.
     * 
     * @param int $applicationId
     * @param int|null $page
     * @param int|null $limit
     * @param bool $onlyRoot
     * @param array $filter
     * @param array $sort
     * @return mixed
     */
    public static function getTableOfContents(int $applicationId, int|null $page = null, int|null $limit = null, bool $onlyRoot = false, array $filter = [], array $sort = []): mixed
    {
        $tableOfContents = TableOfContent::filterPage($filter)
            ->where('application_id', $applicationId)
            ->sortPage($sort);

        if ($onlyRoot) {
            $tableOfContents = $tableOfContents->where('parent_id', null);
        }

        if (isset($page) && isset($limit)) {
            return $tableOfContents->paginate($limit, ['*'], 'page', $page);
        }

        return $tableOfContents->get();
    }

    public static function getTableOfContentById(int $id)
    {
        return TableOfContent::findOrFail($id);
    }

    public static function getTableOfContentWithDescendants(int $id)
    {
        $tableOfContent = static::getTableOfContentById($id);
        $descendant = $tableOfContent->descendant;
        $tableOfContent->descendants = TableOfContent::whereRaw(
            'left(descendant, ' . strlen($descendant) . ') =' . "'" . $descendant . "'"
        )
            ->whereNot('id', $tableOfContent->id)
            ->orderBy('descendant', 'asc')
            ->get();
        return $tableOfContent;
    }

    /**
     * Ambil hanya root data daftar isi.
     * 
     * @param int $applicationId
     * @param int|null $page
     * @param int|null $limit
     * @param array $filter
     * @return mixed
     */
    public static function getRootTableOfContents(int $applicationId, int|null $page = null, int|null $limit = null, array $filter = [], array $sort = [])
    {
        return static::getTableOfContents(
            applicationId: $applicationId,
            page: $page,
            limit: $limit,
            onlyRoot: true,
            filter: $filter,
            sort: $sort
        );
    }

    /**
     * Buatkan daftar isi baru.
     * 
     * @param array $data
     * @return TableOfContent
     */
    public static function createTableOfContent($data): TableOfContent
    {
        // validasi slug tidak boleh sama.
        Validator::make($data, [
            'slug' => [
                Rule::unique('pgsql.' . TableOfContent::getTableName())
                    ->where('application_id', $data['application_id'])
                    ->where('deleted_at', null)
            ]
        ], [
            'slug.unique' => 'Slug sudah terdaftar'
        ])->validate();


        // Ambil descendant
        if ($data['level'] > 1) {
            // Jika level lebih dari 1 maka ambil descendant terakhir dari parent
            $parentDescendant =  TableOfContent::where('id', $data['parent_id'])->max('descendant');

            // Check descendant di level yang sama
            $descendant =  explode('.', TableOfContent::where('parent_id', $data['parent_id'])->max('descendant'));
            $lastOrder = end($descendant);
            $data['descendant'] = $parentDescendant . '.' . str_pad((int)$lastOrder + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $descendant =  explode('.', TableOfContent::max('descendant'));
            $lastOrder = end($descendant);
            $data['descendant'] = str_pad((int)$lastOrder + 1, 4, '0', STR_PAD_LEFT);
        }

        // Buatkan daftar isi baru.
        $tableOfContents = TableOfContent::create($data);
        return $tableOfContents;
    }

    /**
     * Buatkan daftar isi baru.
     * 
     * @param array $data
     * @return TableOfContent
     */
    public static function createTableOfContentWithDescendant($data)
    {
        // Buatkan slug dari judul
        $data['slug'] = preg_replace('/\s+/', '-', strtolower($data['title'])) . '-' . Str::random(4);

        // Kalau pertama insert maka level diset 1
        $data['level'] = 1;
        $children = $data['children'];

        // Unset children
        unset($data['children']);

        DB::beginTransaction();

        $tableOfContent = static::createTableOfContent($data);
        static::saveDescendants($tableOfContent, $children);

        DB::commit();

        return $tableOfContent;
    }

    /**
     * Update daftar isi.
     * 
     * @param int $id
     * @param array $data
     * @return TableOfContent
     */
    public static function updateTableOfContent(int $id, array $data = []): TableOfContent
    {
        $tableOfContent = TableOfContent::find($id);
        // validasi slug tidak boleh sama.
        Validator::make($data, [
            'slug' => [
                Rule::unique('pgsql.' . TableOfContent::getTableName())
                    ->where('application_id', $data['application_id'])
                    ->where('deleted_at', null)
            ]
        ], [
            'slug.unique' => 'Slug sudah terdaftar'
        ])->validate();

        if ($data['level'] > 1) {
            // Jika level lebih dari 1 maka ambil descendant terakhir dari parent
            $parentDescendant =  TableOfContent::where('id', $data['parent_id'])->first();

            $data['descendant'] = $parentDescendant->descendant . '.' . str_pad((int)$data['descendant'], 4, '0', STR_PAD_LEFT);
        }

        // Update daftar isi baru.
        $tableOfContent->update($data);
        return $tableOfContent;
    }

    /**
     * Update daftar isi dan children.
     * 
     * @param array $data
     * @return TableOfContent
     */
    public static function updateTableOfContentWithDescendant($id, $data)
    {
        // Buatkan slug dari judul
        $data['slug'] = preg_replace('/\s+/', '-', strtolower($data['title'])) . '-' . Str::random(4);

        // Kalau pertama insert maka level diset 1
        $data['level'] = 1;
        $children = $data['children'];

        // Unset children
        unset($data['children']);

        DB::beginTransaction();

        $tableOfContent = static::updateTableOfContent($id, $data);

        $updateData = [];

        static::saveDescendants($tableOfContent, $children, $updateData);

        // Hapus data yang tidak ada dalam list
        $parentDescendant = $tableOfContent->descendant;
        TableOfContent::whereRaw(
            'left(descendant, ' . strlen($parentDescendant) . ') =' . "'" . $parentDescendant . "'"
        )
            ->whereNot('id', $tableOfContent->id)
            ->whereNotIn('id', $updateData)
            ->delete();

        DB::commit();

        return $tableOfContent;
    }

    private static function saveDescendants($parent, $data, &$saved = []): void
    {
        $parent = $parent->only('id', 'application_id', 'level', 'created_by', 'updated_by');

        // Urutkan index yang acak
        $data = array_values($data);

        // Simpan data recursive
        if (isset($data)) {
            foreach ($data as $k => $item) {
                // level + 1 karena ketika save child levelnya lebih dari 1 level
                $item['level'] = (int) $parent['level'] + 1;
                $item['parent_id'] = (int) $parent['id'];
                $item['application_id'] = $parent['application_id'];
                $item['created_by'] = $parent['created_by'];
                $item['updated_by'] = $parent['updated_by'];
                $item['slug'] = preg_replace('/\s+/', '-', strtolower($item['title'])) . '-' . Str::random(4);

                if (isset($item['id'])) {
                    $item['descendant'] = $k + 1;
                    $child = static::updateTableOfContent($item['id'], $item);
                } else {
                    $child = static::createTableOfContent($item);
                }

                array_push($saved, $child->id);

                if (isset($child) && isset($item['children'])) {
                    static::saveDescendants(parent: $child, data: $item['children'], saved: $saved);
                }
            }
        }
    }
}
