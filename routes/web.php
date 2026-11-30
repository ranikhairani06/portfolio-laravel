<?php

use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

// ==================================================
// HALAMAN PUBLIK
// ==================================================

// Halaman Home menampilkan project unggulan dan skills yang di-cache.
Route::get('/', [ProjectController::class, 'home'])->name('home');
// Halaman About dan Education memuat data experiences dan educations yang di-cache.
Route::get('/about', [ProjectController::class, 'about'])->name('about');
Route::get('/education', [ProjectController::class, 'education'])->name('education');

// Daftar project dan detail published tersedia untuk semua pengunjung.
Route::get('/projects', [ProjectController::class, 'index'])
    ->name('projects.index');

// ==================================================
// CONTACT FORM
// ==================================================

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// ==================================================
// DASHBOARD BAWAAN LARAVEL BREEZE
// ==================================================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ==================================================
// ROUTE PENGGUNA YANG SUDAH LOGIN
// ==================================================

Route::middleware('auth')->group(function () {

    // Profile saya
    Route::get('/profile-saya', function () {
        return view('profile-saya', [
            'user' => auth()->user(),
        ]);
    })->name('profile.saya');
});

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/post/contacts', [ContactAdminController::class, 'index'])
        ->name('post.contacts.index');

    Route::get('/post/contacts/{contact}', [ContactAdminController::class, 'show'])
        ->name('post.contacts.show');

    // Dashboard pengelolaan project
    Route::get('/projects/dashboard', [DashboardController::class, 'index'])
        ->name('projects.dashboard');

    // Bersihkan cache portofolio dari dashboard admin
    Route::post('/projects/dashboard/cache/clear', [DashboardController::class, 'clearCache'])
        ->name('projects.dashboard.cache.clear');

    // Kelola Skill
    Route::get('/skills/{id}/edit', [SkillController::class, 'edit'])
        ->name('skills.edit');

    Route::put('/skills/{id}', [SkillController::class, 'update'])
        ->name('skills.update');

    // Gallery project
    Route::post('/projects/{project}/gallery', [ProjectGalleryController::class, 'store'])
        ->name('projects.gallery.store');

    Route::put('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'update'])
        ->name('projects.gallery.update');

    Route::delete('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])
        ->name('projects.gallery.destroy');

    // Trash project
    Route::get('/projects/trash', [ProjectController::class, 'trash'])
        ->name('projects.trash');

    // Restore project
    Route::patch('/projects/{id}/restore', [ProjectController::class, 'restore'])
        ->name('projects.restore');

    // Hapus project permanen
    Route::delete('/projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])
        ->name('projects.forceDelete');

    // CRUD project
    Route::resource('projects', ProjectController::class)
        ->except(['index', 'show']);

    // CRUD experience dan education untuk admin
    Route::resource('experiences', ExperienceController::class)
        ->except(['show']);

    Route::resource('educations', EducationController::class)
        ->except(['show']);

});

// Route detail diletakkan setelah route statis pengelolaan, seperti trash.
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])
    ->name('projects.show');

Route::middleware('auth')->group(function () {

    // ==================================================
    // PROFILE BAWAAN LARAVEL BREEZE
    // ==================================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// ==================================================
// DASHBOARD ADMIN LAMA
// ==================================================

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard', [
            'totalProjects' => Project::count(),
            'adminName' => auth()->user()->name,
        ]);
    })->name('admin.dashboard');

});

require __DIR__.'/auth.php';
