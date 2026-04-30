<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Knowledgebase\Changelog;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChangelogPublicController extends Controller
{
    private const SSG_BASE_DIR = 'changelog-public';

    /**
     * Halaman publik daftar changelog (Opsi A: serve static HTML dulu, fallback dynamic).
     * Route: GET /changelog?module=siakad&application_id=1&page=2
     */
    public function index(Request $request)
    {
        $applicationId = $request->query('application_id');
        if (! $applicationId) {
            $app = Application::orderBy('id')->first();
            $applicationId = $app?->id;
        }

        $moduleCode = $request->query('module');
        $page = (int) $request->query('page', 1);
        if ($page < 1) {
            $page = 1;
        }

        $staticPath = $this->getStaticFilePath($applicationId, $moduleCode, $page);
        if ($staticPath && Storage::disk('public')->exists($staticPath)) {
            $fullPath = Storage::disk('public')->path($staticPath);

            return response()->file($fullPath, ['Content-Type' => 'text/html; charset=UTF-8']);
        }

        return $this->indexDynamic($request, $applicationId, $moduleCode);
    }

    /**
     * Path file statis: changelog-public/{appId}/index.html | page-N.html | {module}.html | {module}-page-N.html
     */
    private function getStaticFilePath(?int $applicationId, ?string $moduleCode, int $page): ?string
    {
        if (! $applicationId) {
            return null;
        }
        $dir = self::SSG_BASE_DIR . '/' . $applicationId;
        if ($moduleCode !== null && $moduleCode !== '') {
            $filename = $page === 1 ? $moduleCode . '.html' : $moduleCode . '-page-' . $page . '.html';
        } else {
            $filename = $page === 1 ? 'index.html' : 'page-' . $page . '.html';
        }

        return $dir . '/' . $filename;
    }

    private function indexDynamic(Request $request, $applicationId, $moduleCode)
    {
        $query = Changelog::with(['changelogDetails' => fn ($q) => $q->orderBy('sort_order')])
            ->where('is_published', true);

        if ($applicationId) {
            $query->where('application_id', $applicationId);
        }

        if ($moduleCode !== null && $moduleCode !== '') {
            $query->whereHas('changelogDetails.module', fn ($q) => $q->where('module_code', $moduleCode));
        }

        $changelogs = $query->orderByDesc('release_date')->orderByDesc('id')->paginate(10)->withQueryString();

        $modules = [];
        if ($applicationId) {
            $modules = Module::where('application_id', $applicationId)
                ->orderBy('name')
                ->get(['id', 'module_code', 'name']);
        }

        return view('pages.changelog-public', [
            'changelogs' => $changelogs,
            'modules' => $modules,
            'currentModule' => $moduleCode,
            'applicationId' => $applicationId,
        ]);
    }

    /**
     * Halaman publik detail changelog (Opsi A: serve static HTML dulu, fallback dynamic).
     * Route: GET /changelog/{slug}
     */
    public function show(string $slug)
    {
        $changelog = Changelog::with(['changelogDetails' => fn ($q) => $q->orderBy('sort_order'), 'changelogDetails.module'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if (! $changelog) {
            abort(404);
        }

        $staticPath = $this->getStaticDetailFilePath($changelog->application_id, $slug);
        if ($staticPath && Storage::disk('public')->exists($staticPath)) {
            $fullPath = Storage::disk('public')->path($staticPath);

            return response()->file($fullPath, ['Content-Type' => 'text/html; charset=UTF-8']);
        }

        return $this->showDynamic($changelog);
    }

    /**
     * Path file statis detail: changelog-public/{appId}/{slug}.html
     */
    private function getStaticDetailFilePath(int $applicationId, string $slug): string
    {
        $dir = self::SSG_BASE_DIR . '/' . $applicationId;

        return $dir . '/' . $slug . '.html';
    }

    private function showDynamic(Changelog $changelog)
    {
        return view('pages.changelog-detail-public', [
            'changelog' => $changelog,
        ]);
    }
}
