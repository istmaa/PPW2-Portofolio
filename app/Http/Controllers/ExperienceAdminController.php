<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExperienceAdminController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('sort_order')->latest()->get();

        return view('posts.experiences.index', compact('experiences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role' => 'required|string|max:120',
            'organization' => 'required|string|max:150',
            'period' => 'required|string|max:60',
            'description' => 'required|string|min:10',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Experience::create($validated);
        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan dan cache diperbarui.');
    }

    public function update(Request $request, Experience $experience)
    {
        $validated = $request->validate([
            'role' => 'required|string|max:120',
            'organization' => 'required|string|max:150',
            'period' => 'required|string|max:60',
            'description' => 'required|string|min:10',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? $experience->sort_order;

        $experience->update($validated);
        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')
            ->with('success', 'Pengalaman berhasil diperbarui dan cache dihapus.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')
            ->with('success', 'Pengalaman berhasil dihapus dan cache diperbarui.');
    }
}
