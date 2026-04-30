<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\RatingQuestionManagementService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class RatingQuestionController extends Controller
{
    private function getService(): RatingQuestionManagementService
    {
        return RatingQuestionManagementService::create([
            'username' => auth()->user()?->name ?? 'system',
        ]);
    }

    /**
     * Daftar pertanyaan rating (wajib, opsional, diarsipkan).
     */
    public function index()
    {
        $questions = $this->getService()->getAll();
        $archived = $this->getService()->getArchived();

        $mandatory = collect($questions['mandatory'])->map(function ($q) {
            $q['attached_count'] = $this->getService()->countAttachedModules($q['id']);
            return $q;
        });

        $optional = collect($questions['optional'])->map(function ($q) {
            $q['attached_count'] = $this->getService()->countAttachedModules($q['id']);
            return $q;
        });

        $archivedList = collect($archived)->map(function ($q) {
            return $q;
        });

        return view('pages.apps.rating-questions.index', compact('mandatory', 'optional', 'archivedList'));
    }

    /**
     * Detail pertanyaan (read-only untuk wajib, editable untuk opsional).
     */
    public function show(string $id)
    {
        try {
            $question = $this->getService()->findById((int) $id);
        } catch (ModelNotFoundException $e) {
            abort(404);
        }

        $attachedCount = $this->getService()->countAttachedModules((int) $id);

        return view('pages.apps.rating-questions.show', compact('question', 'attachedCount'));
    }

    /**
     * Simpan pertanyaan opsional baru.
     */
    public function store(Request $request)
    {
        try {
            $this->getService()->createQuestion($request->all());
            return redirect()->route('apps.rating-questions.index')
                ->with('success', 'Pertanyaan berhasil ditambahkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Update pertanyaan opsional.
     */
    public function update(Request $request, string $id)
    {
        try {
            $this->getService()->update((int) $id, $request->all());
            return redirect()->route('apps.rating-questions.index')
                ->with('success', 'Pertanyaan berhasil diperbarui.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Arsipkan pertanyaan.
     */
    public function archive(string $id)
    {
        try {
            $this->getService()->archive((int) $id);
            return redirect()->route('apps.rating-questions.index')
                ->with('success', 'Pertanyaan berhasil diarsipkan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Restore pertanyaan dari arsip.
     */
    public function restore(string $id)
    {
        try {
            $this->getService()->restore((int) $id);
            return redirect()->route('apps.rating-questions.index')
                ->with('success', 'Pertanyaan berhasil direstore.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
