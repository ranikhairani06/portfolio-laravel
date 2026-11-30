<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    /**
     * Menampilkan daftar pengalaman untuk dikelola admin.
     */
    public function index(): View
    {
        $experiences = Experience::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('experiences.index', compact('experiences'));
    }

    /**
     * Menampilkan form tambah pengalaman.
     */
    public function create(): View
    {
        return view('experiences.create');
    }

    /**
     * Menyimpan pengalaman baru dan menghapus cache portfolio.experiences.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'organization' => 'required|string|max:150',
            'period' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Experience::create($validated);

        // Hapus cache daftar pengalaman setelah data baru tersimpan.
        Cache::forget('portfolio.experiences');

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengalaman.
     */
    public function edit(Experience $experience): View
    {
        return view('experiences.edit', compact('experience'));
    }

    /**
     * Memperbarui pengalaman dan menghapus cache portfolio.experiences.
     */
    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'organization' => 'required|string|max:150',
            'period' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $experience->update($validated);

        // Hapus cache daftar pengalaman setelah perubahan tersimpan.
        Cache::forget('portfolio.experiences');

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Pengalaman berhasil diperbarui.');
    }

    /**
     * Menghapus pengalaman dan menghapus cache portfolio.experiences.
     */
    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        // Hapus cache daftar pengalaman setelah data dihapus.
        Cache::forget('portfolio.experiences');

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Pengalaman berhasil dihapus.');
    }
}
