<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Models\Project;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featured = Cache::remember('portfolio.featured', 1800, fn () =>
        Project::with('category')
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get()
            ->map(fn ($project) => [
                'title'             => $project->title,
                'slug'              => $project->slug,
                'short_description' => $project->short_description,
                'thumbnail'         => $project->thumbnail,
                'category_name'     => $project->category?->name,
                'project_date'      => $project->project_date?->format('d M Y'),
                'is_featured'       => $project->is_featured,
            ])
            ->all()
    );

    return view('home', compact('featured'));
})->name('home');

Route::get('/about', function () {
    return view('about'); 
})->name('about');

Route::get('/education', function () {
    return view('education'); 
})->name('education');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/dashboard/cache/clear', [DashboardController::class, 'clearCache'])
        ->name('admin.cache.clear');

    Route::resource('projects', ProjectController::class)->except(['index', 'show']);

    Route::get('/trash', [ProjectController::class, 'trash'])->name('projects.trash');
    Route::post('/projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    Route::delete('/projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete');

    Route::post('/projects/{project}/gallery', [ProjectGalleryController::class, 'store'])->name('projects.gallery.store');
    Route::put('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'updateCaption'])->name('projects.gallery.updateCaption');
    Route::delete('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.gallery.destroy');

    Route::get('/contacts', [ContactAdminController::class, 'index'])->name('admin.contacts.index');
    Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])->name('admin.contacts.show');
});

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile-saya', function () {
        return view('profile-saya', ['user' => Auth::user()]);
    })->name('profile.show');
});

require __DIR__.'/auth.php';
