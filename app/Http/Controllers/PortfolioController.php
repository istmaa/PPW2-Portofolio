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
                'publishedCount' => 0,
            ]);
        }

        $featuredProjects = Project::published()
            ->with('category')
            ->latest('project_date')
            ->latest('id')
            ->take(4)
            ->get();

        $publishedCount = Project::published()->count();

        return view('home', compact('featuredProjects', 'publishedCount'));
    }

    public function about()
    {
        $experiences = collect(Cache::remember(
            'portfolio.experiences',
            3600,
            fn () => Experience::orderBy('sort_order')->latest()->get()->toArray()
        ))->map(fn (array $item) => (object) $item);

        return view('about', compact('experiences'));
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
