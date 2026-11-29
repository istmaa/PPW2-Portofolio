<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EducationAdminController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('sort_order')->latest()->get();

        return view('posts.educations.index', compact('educations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:150',
            'program' => 'required|string|max:150',
            'period' => 'required|string|max:60',
            'description' => 'required|string|min:10',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Education::create($validated);
        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')
            ->with('success', 'Riwayat pendidikan berhasil ditambahkan dan cache diperbarui.');
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:150',
            'program' => 'required|string|max:150',
            'period' => 'required|string|max:60',
            'description' => 'required|string|min:10',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? $education->sort_order;

        $education->update($validated);
        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')
            ->with('success', 'Riwayat pendidikan berhasil diperbarui dan cache dihapus.');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')
            ->with('success', 'Riwayat pendidikan berhasil dihapus dan cache diperbarui.');
    }
}
