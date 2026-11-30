<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Daftar key cache portofolio yang dipantau dan dapat dibersihkan admin.
    private const PORTFOLIO_CACHE_KEYS = [
        'portfolio.featured',
        'portfolio.categories',
        'portfolio.skills',
        'portfolio.experiences',
        'portfolio.educations',
    ];

    public function index(): View
    {
        // Menghitung total project
        $totalProjects = Project::count();

        // Menghitung project berdasarkan status
        $publishedProjects = Project::where('status', 'published')->count();
        $draftProjects = Project::where('status', 'draft')->count();

        // Menghitung jumlah project pada setiap kategori
        $categories = Category::withCount('projects')->get();

        $totalCategories = Category::count();
        $totalSkills = Skill::count();
        $totalMessages = Contact::count();
        $unreadMessages = Contact::where('is_read', false)->count();

        // Mengambil 5 skill yang paling banyak digunakan
        $topSkills = Skill::withCount('projects')
            ->orderByDesc('projects_count')
            ->take(5)
            ->get();

        // Mengambil 5 project terbaru beserta kategorinya
        $latestProjects = Project::with('category')
            ->latest()
            ->take(5)
            ->get();

        // Memeriksa status tiap key cache portofolio.
        $cacheStatuses = [];
        foreach (self::PORTFOLIO_CACHE_KEYS as $key) {
            $cacheStatuses[$key] = Cache::has($key);
        }

        // Menghitung jumlah job pending dan job gagal di database queue.
        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

        return view('post.dashboard.index', compact(
            'totalProjects',
            'totalCategories',
            'totalSkills',
            'totalMessages',
            'unreadMessages',
            'publishedProjects',
            'draftProjects',
            'categories',
            'topSkills',
            'latestProjects',
            'cacheStatuses',
            'pendingJobs',
            'failedJobs'
        ));
    }

    /**
     * Menghapus seluruh key cache portofolio secara selektif.
     */
    public function clearCache(): RedirectResponse
    {
        // Hapus setiap key cache portofolio satu per satu tanpa cache:clear.
        foreach (self::PORTFOLIO_CACHE_KEYS as $key) {
            Cache::forget($key);
        }

        return redirect()
            ->route('projects.dashboard')
            ->with('success', 'Cache portofolio berhasil dibersihkan.');
    }
}
