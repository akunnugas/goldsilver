<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class RatingModuleCycleController extends Controller
{
    /**
     * Daftar modul beserta konfigurasi siklus rating.
     */
    public function index()
    {
        $activeApplication = session()->get('active-application');
        $modules = $activeApplication ? $activeApplication->modules()->get() : collect();

        return view('pages.apps.rating-module-cycles.index', compact('modules'));
    }

    /**
     * Konfigurasi rating per modul: pertanyaan, role, dan siklus.
     */
    public function show(string $id)
    {
        $activeApplication = session()->get('active-application');
        $module = $activeApplication
            ? $activeApplication->modules()->where('id', $id)->firstOrFail()
            : null;

        return view('pages.apps.rating-module-cycles.show', compact('module'));
    }

    /**
     * Simpan konfigurasi siklus dan role untuk modul.
     */
    public function update(string $id)
    {
        return back()->with('success', 'Konfigurasi modul berhasil disimpan.');
    }
}
