<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request)
    {
        $isAdmin = auth()->user()?->role === 'admin';
        $search = $request->query('search', '');
        $category = $request->query('category', '');
        $technology = $request->query('technology', '');
        $status = $request->query('status', '');
        $sort = $request->query('sort', 'terbaru');

        $perPage = (int) $request->query('per_page', 10);

        if (! in_array($perPage, [5, 10, 25])) {
            $perPage = 10;
        }

        $query = Project::query()
            ->with(['category', 'technologies'])

            // Pengguna non-admin hanya melihat project Published.
            ->when(
                ! $isAdmin,
                fn ($q) => $q->where('status', 'published')
            )

            ->when($search, function ($q, $search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($category, function ($q, $category) {
                $q->whereHas('category', function ($subQuery) use ($category) {
                    $subQuery->where('slug', $category);
                });
            })
            ->when($technology, function ($q, $technology) {
                $q->whereHas('technologies', function ($subQuery) use ($technology) {
                    $subQuery->where('slug', $technology);
                });
            })

            // Filter status hanya berlaku untuk admin.
            ->when(
                $isAdmin
                    && in_array($status, ['draft', 'published']),
                fn ($q) => $q->where('status', $status)
            );

        switch ($sort) {
            case 'terlama':
                $query->oldest();
                break;

            case 'az':
                $query->orderBy('title', 'asc');
                break;

            case 'tanggal':
                $query->orderBy('project_date', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        $projects = $query->paginate($perPage)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();

        return view('projects.index', compact(
            'projects',
            'categories',
            'technologies',
            'search',
            'category',
            'technology',
            'status',
            'sort',
            'perPage',
            'isAdmin'
        ));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $skills = Skill::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();

        return view('projects.create', compact(
            'categories',
            'skills',
            'technologies'
        ));
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|min:5|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'category_id' => 'nullable|exists:categories,id',

            'skills' => 'nullable|array',
            'skills.*' => 'integer|distinct|exists:skills,id',

            'technologies' => 'nullable|array',
            'technologies.*' => 'integer|distinct|exists:technologies,id',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',

            'project_date' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
        ]);

        $validatedData['is_featured'] = $request->boolean('is_featured');

        $selectedSkills = $validatedData['skills'] ?? [];
        $selectedTechnologies = $validatedData['technologies'] ?? [];

        unset($validatedData['skills'], $validatedData['technologies']);

        if ($request->hasFile('thumbnail')) {
            $validatedData['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $validatedData['slug'] = Str::slug($validatedData['title']);

        $project = Project::create($validatedData);

        $project->skills()->sync($selectedSkills);
        $project->technologies()->sync($selectedTechnologies);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        abort_unless(
            $project->status === 'published'
            || auth()->user()?->role === 'admin',
            404
        );

        $project->load([
            'category',
            'skills',
            'technologies',
            'images',
        ]);

        return view('projects.show')->with('project', $project);
    }

    /**
     * Show the form for editing a project.
     */
    public function edit(string $id)
    {
        $project = Project::with([
            'skills',
            'technologies',
            'images',
        ])->findOrFail($id);

        $categories = Category::orderBy('name')->get();
        $skills = Skill::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();

        return view('projects.edit', compact(
            'project',
            'categories',
            'skills',
            'technologies'
        ));
    }

    /**
     * Update an existing project.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validatedData = $request->validate([
            'title' => 'required|string|min:5|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'category_id' => 'nullable|exists:categories,id',

            'skills' => 'nullable|array',
            'skills.*' => 'integer|distinct|exists:skills,id',

            'technologies' => 'nullable|array',
            'technologies.*' => 'integer|distinct|exists:technologies,id',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',

            'project_date' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
        ]);

        $selectedSkills = $validatedData['skills'] ?? [];
        $selectedTechnologies = $validatedData['technologies'] ?? [];

        unset($validatedData['skills'], $validatedData['technologies']);

        // Checkbox yang tidak dicentang dianggap false.
        $validatedData['is_featured'] = $request->boolean('is_featured');

        // Mengganti thumbnail jika ada file baru.
        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }

            $validatedData['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        // Menyimpan perubahan data project.
        $project->update($validatedData);

        // Memperbarui relasi skill dan technology.
        $project->skills()->sync($selectedSkills);
        $project->technologies()->sync($selectedTechnologies);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Remove a project.
     */
    public function destroy(Project $project)
    {
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    /**
     * Display trashed projects.
     */
    public function trash()
    {
        $projects = Project::onlyTrashed()->get();

        return view('projects.trash')->with('projects', $projects);
    }

    /**
     * Restore a deleted project.
     */
    public function restore(string $id)
    {
        $project = Project::withTrashed()->findOrFail($id);

        $project->restore();

        return redirect()
            ->route('projects.trash')
            ->with('success', 'Project berhasil dipulihkan.');
    }

    /**
     * Permanently delete a project.
     */
    public function forceDelete(string $id)
    {
        $project = Project::withTrashed()->findOrFail($id);

        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->forceDelete();

        return redirect()
            ->route('projects.trash')
            ->with('success', 'Project berhasil dihapus secara permanen.');
    }
}
