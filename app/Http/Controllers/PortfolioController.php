<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PortfolioController extends Controller
{
    public function home()
    {
        if (! Schema::hasTable('projects')) {
            return view('home', [
                'featuredProjects' => collect(),
            ]);
        }

        $featuredProjects = Project::published()
            ->with('category')
            ->where(function ($query) {
                $query->where('is_featured', true)
                    ->orWhereIn('project_type', ['actual', 'planned']);
            })
            ->orderByDesc('is_featured')
            ->orderByRaw("CASE WHEN project_type = 'actual' THEN 0 WHEN project_type = 'planned' THEN 1 ELSE 2 END")
            ->orderByDesc('project_date')
            ->take(5)
            ->get();

        // Fallback for fresh test databases that only seed standard published rows.
        if ($featuredProjects->isEmpty()) {
            $featuredProjects = Project::published()
                ->with('category')
                ->latest('project_date')
                ->latest('id')
                ->take(4)
                ->get();
        }

        return view('home', compact('featuredProjects'));
    }

    public function about()
    {
        $experiences = collect(Cache::remember(
            'portfolio.experiences',
            3600,
            fn () => Experience::orderBy('sort_order')->latest()->get()->toArray()
        ))->map(fn (array $item) => (object) $item);

        $educations = collect(Cache::remember(
            'portfolio.educations',
            3600,
            fn () => Education::orderBy('sort_order')->latest()->get()->toArray()
        ))->map(fn (array $item) => (object) $item);

        return view('about', compact('experiences', 'educations'));
    }

    public function education()
    {
        $educations = collect(Cache::remember(
            'portfolio.educations',
            3600,
            fn () => Education::orderBy('sort_order')->latest()->get()->toArray()
        ))->map(fn (array $item) => (object) $item);

        return view('education', compact('educations'));
    }
}
