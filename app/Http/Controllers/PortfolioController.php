<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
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
