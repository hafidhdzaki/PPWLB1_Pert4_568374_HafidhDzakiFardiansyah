<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $isAdmin = Auth::user()?->role === 'admin';

        $projectsQuery = Project::query()
            ->when(! $isAdmin, fn ($query) => $query->where('status', 'published'));

        $cacheKeys = [
            'portfolio.featured'     => 'Featured Projects',
            'portfolio.categories'   => 'Project Categories',
            'portfolio.technologies' => 'Project Technologies',
        ];

        $cacheStatuses = [];
        foreach ($cacheKeys as $key => $label) {
            $cacheStatuses[] = [
                'key'    => $key,
                'label'  => $label,
                'active' => Cache::has($key),
            ];
        }

        return view('dashboard', [
            'isAdmin'         => $isAdmin,
            'totalProjects'   => (clone $projectsQuery)->count(),
            'totalCategories' => Category::count(),
            'totalMessages'   => Contact::count(),
            'unreadMessages'  => Contact::where('is_read', false)->count(),
            'pendingJobs'     => DB::table('jobs')->count(),
            'failedJobs'      => DB::table('failed_jobs')->count(),
            'cacheStatuses'   => $cacheStatuses,
            'latestProjects'  => $projectsQuery->with('category')->latest()->take(5)->get(),
        ]);
    }

    public function clearCache(Request $request)
    {
        $keys = [
            'portfolio.featured',
            'portfolio.categories',
            'portfolio.technologies',
        ];

        if ($request->filled('key') && in_array($request->key, $keys, true)) {
            Cache::forget($request->key);
            return back()->with('success', "Cache {$request->key} berhasil dibersihkan.");
        }

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Seluruh cache portofolio berhasil dibersihkan.');
    }
}