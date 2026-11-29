<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();
        $publishedProjects = Project::where('status', 'published')->count();
        $draftProjects = Project::where('status', 'draft')->count();
        $totalCategories = Category::count();
        $totalMessages = Contact::count();
        $unreadMessages = Contact::where('is_read', false)->count();

        $cacheExperiences = Cache::has('portfolio.experiences');
        $cacheEducations = Cache::has('portfolio.educations');

        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

        $recentContacts = Contact::latest()->orderByDesc('id')->take(5)->get();

        return view('posts.dashboard', compact(
            'totalProjects',
            'publishedProjects',
            'draftProjects',
            'totalCategories',
            'totalMessages',
            'unreadMessages',
            'cacheExperiences',
            'cacheEducations',
            'pendingJobs',
            'failedJobs',
            'recentContacts'
        ));
    }

    public function clearCache(Request $request)
    {
        $target = $request->input('key', 'all');

        if ($target === 'experiences') {
            Cache::forget('portfolio.experiences');
            $message = 'Cache Experiences berhasil dibersihkan.';
        } elseif ($target === 'educations') {
            Cache::forget('portfolio.educations');
            $message = 'Cache Educations berhasil dibersihkan.';
        } else {
            Cache::forget('portfolio.experiences');
            Cache::forget('portfolio.educations');
            $message = 'Cache Experiences dan Educations berhasil dibersihkan.';
        }

        return redirect()->route('post.dashboard')->with('success', $message);
    }
}
