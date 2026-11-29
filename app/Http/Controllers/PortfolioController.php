<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    public function about()
    {
        $experiences = Cache::remember(
            'portfolio.experiences',
            3600,
            fn () => Experience::orderBy('sort_order')->latest()->get()
        );

        return view('about', compact('experiences'));
    }

    public function education()
    {
        $educations = Cache::remember(
            'portfolio.educations',
            3600,
            fn () => Education::orderBy('sort_order')->latest()->get()
        );

        return view('education', compact('educations'));
    }
}
