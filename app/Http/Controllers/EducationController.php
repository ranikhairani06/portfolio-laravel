<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class EducationController extends Controller
{
    /**
     * Menampilkan daftar riwayat pendidikan untuk dikelola admin.
     */
    public function index(): View
    {
        $educations = Education::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('educations.index', compact('educations'));
    }

    /**
     * Menampilkan form tambah pendidikan.
     */
    public function create(): View
    {
        return view('educations.create');
    }

    /**
     * Menyimpan pendidikan baru dan menghapus cache portfolio.educations.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:100',
            'level' => 'required|string|max:100',
            'institution' => 'required|string|max:150',
            'period' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Education::create($validated);

        // Hapus cache daftar pendidikan setelah data baru tersimpan.
        Cache::forget('portfolio.educations');

        return redirect()
            ->route('educations.index')
            ->with('success', 'Pendidikan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pendidikan.
     */
    public function edit(Education $education): View
    {
        return view('educations.edit', compact('education'));
    }

    /**
     * Memperbarui pendidikan dan menghapus cache portfolio.educations.
     */
    public function update(Request $request, Education $education): RedirectResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:100',
            'level' => 'required|string|max:100',
            'institution' => 'required|string|max:150',
            'period' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $education->update($validated);

        // Hapus cache daftar pendidikan setelah perubahan tersimpan.
        Cache::forget('portfolio.educations');

        return redirect()
            ->route('educations.index')
            ->with('success', 'Pendidikan berhasil diperbarui.');
    }

    /**
     * Menghapus pendidikan dan menghapus cache portfolio.educations.
     */
    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        // Hapus cache daftar pendidikan setelah data dihapus.
        Cache::forget('portfolio.educations');

        return redirect()
            ->route('educations.index')
            ->with('success', 'Pendidikan berhasil dihapus.');
    }
}
